<?php

namespace App\Livewire\Registrations;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Student;
use App\Models\Program;
use App\Models\Level;
use App\Models\AcademicYear;
use App\Models\CashAccount;
use App\Models\Payment;
use App\Models\Registration;
use App\Traits\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class RegistrationManager extends Component
{
    use WithPagination, WithFileUploads,Notifiable;

    // Propriétés du formulaire d'inscription
    public $student_id;
    public $program_id;
    public $level_id;
    public $academic_year_id;
    public $amount_paid = 0;
    public $tuition_fee = 0;
    public $remaining_amount = 0;
    public $payment_status = 'pending';

    // Propriétés étudiant
    public $first_name;
    public $last_name;
    public $birth_date;
    public $birth_place;
    public $phone;
    public $email;
    public $address;
    public $photo;
    public $parent_name;
    public $parent_phone;
    public $sexe;
    public $num_cni;
    public $nationalite;
    public $region;

    // États
    public $showRegistrationModal = false;
    public $showDeleteModal = false;
    public $deleteId = null;
    public $search = '';
    public $programFilter = '';
    public $levelFilter = '';
    public $yearFilter = '';

    // Pour stocker les options dynamiques
    public $availableLevels = [];

    protected $registrationRules = [
        'program_id' => 'required|exists:programs,id',
        'level_id' => 'required|exists:levels,id',
        'academic_year_id' => 'required|exists:academic_years,id',
        'amount_paid' => 'nullable|integer|min:0',
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'birth_date' => 'required|date|before:today',
        'birth_place' => 'nullable|string|max:255',
        'phone' => 'nullable|string|max:20',
        'email' => 'nullable|email|max:255',
        'address' => 'nullable|string|max:500',
        'photo' => 'nullable|image|max:2048',
        'parent_name' => 'nullable|string|max:255',
        'parent_phone' => 'nullable|string|max:20',
        'sexe' => 'required|string',
        'nationalite' => 'required',
        'num_cni'=> 'nullable|string|max:255',
        'region'=>'nullable|string|max:255'
    ];

    public function mount()
    {
        $this->resetForm();
        $this->loadLevels();
    }

    public function resetForm()
    {
        $this->student_id = null;
        $this->program_id = null;
        $this->level_id = null;
        $this->academic_year_id = getCurrentAcademicYearId();
        $this->amount_paid = 0;
        $this->tuition_fee = 0;
        $this->remaining_amount = 0;

        $this->first_name = '';
        $this->last_name = '';
        $this->birth_date = '';
        $this->birth_place = '';
        $this->phone = '';
        $this->email = '';
        $this->address = '';
        $this->photo = null;
        $this->parent_name = '';
        $this->parent_phone = '';
        $this->num_cni = '';
        $this->nationalite = '';
        $this->sexe = '';
        $this->region = '';

        $this->resetErrorBag();
    }

    public function loadLevels()
    {
        $this->availableLevels = Level::where('is_active', true)
            ->orderBy('program_id')
            ->orderBy('rank')
            ->get();
    }

    public function openRegistrationModal()
    {
        $this->resetForm();
        $this->loadLevels();
        $this->showRegistrationModal = true;
    }

    public function closeRegistrationModal()
    {
        $this->showRegistrationModal = false;
        $this->resetForm();
    }

    public function updatedProgramId($value)
    {
        if ($value) {
            $this->availableLevels = Level::where('program_id', $value)
                ->where('is_active', true)
                ->orderBy('rank')
                ->get();

            $firstLevel = $this->availableLevels->first();
            if ($firstLevel) {
                $this->level_id = $firstLevel->id;
                $this->tuition_fee = (int) ($firstLevel->tuition_fee ?? 0);
            } else {
                $this->level_id = null;
                $this->tuition_fee = 0;
            }
        } else {
            $this->availableLevels = Level::where('is_active', true)
                ->orderBy('program_id')
                ->orderBy('rank')
                ->get();
            $this->level_id = null;
            $this->tuition_fee = 0;
        }

        $this->remaining_amount = $this->tuition_fee - (int) $this->amount_paid;
        if ($this->remaining_amount < 0) $this->remaining_amount = 0;
    }

    public function updatedLevelId($value)
    {
        if ($value) {
            $level = Level::find($value);
            $this->tuition_fee = (int) ($level?->tuition_fee ?? 0);
        } else {
            $this->tuition_fee = 0;
        }

        $this->remaining_amount = $this->tuition_fee - (int) $this->amount_paid;
        if ($this->remaining_amount < 0) $this->remaining_amount = 0;
    }

    public function updatedAmountPaid($value)
    {
        $this->remaining_amount = $this->tuition_fee - (int) ($value ?? 0);
        if ($this->remaining_amount < 0) $this->remaining_amount = 0;

        if ($this->remaining_amount <= 0) {
            $this->payment_status = 'paid';
        } elseif ((int) $this->amount_paid > 0) {
            $this->payment_status = 'partial';
        } else {
            $this->payment_status = 'pending';
        }
    }

    public function register()
    {
        $this->validate($this->registrationRules);

        // Convertir en entier
        $amountPaid = (int) $this->amount_paid;
        $remainingAmount = $this->tuition_fee - $amountPaid;
        if ($remainingAmount < 0) $remainingAmount = 0;

        $paymentStatus = $remainingAmount <= 0 ? 'paid' : ($amountPaid > 0 ? 'partial' : 'pending');

        $program = Program::find($this->program_id);
        $photoPath = null;

        // Démarrer la transaction
        DB::beginTransaction();

        try {
            // 1. Gérer la photo
            if ($this->photo) {
                $photoPath = $this->photo->store('students', 'public');
            }

            // 2. Générer le matricule
            $matricule = $this->generateUniqueMatricule($program->shortcode);

            // 3. Créer l'étudiant
            $student = Student::create([
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'birth_date' => $this->birth_date,
                'birth_place' => $this->birth_place,
                'phone' => $this->phone,
                'email' => $this->email,
                'address' => $this->address,
                'photo' => $photoPath,
                'parent_name' => $this->parent_name,
                'parent_phone' => $this->parent_phone,
                'matricule' => $matricule,
                'sexe' => $this->sexe,
                'nationalite' => $this->nationalite,
                'num_cni' => $this->num_cni,
                'region' => $this->region,

                'status' => 'active',
            ]);

            // 4. Générer le numéro d'inscription
            $registrationNumber = 'INS-' . date('Y') . '-' . str_pad(Registration::max('id') + 1, 6, '0', STR_PAD_LEFT);

            // 5. Créer l'inscription
            $registration = Registration::create([
                'student_id' => $student->id,
                'program_id' => $this->program_id,
                'level_id' => $this->level_id,
                'academic_year_id' => $this->academic_year_id,
                'registration_date' => now(),
                'registration_number' => $registrationNumber,
                'amount_paid' => $amountPaid,
                'remaining_amount' => $remainingAmount,
                'payment_status' => $paymentStatus,
                'status' => 'enrolled',
            ]);
            if($amountPaid > 0){
                $paymentNumber = 'PAY-' . date('Y') . '-' . str_pad((Payment::max('id') ?? 0) + 1, 6, '0', STR_PAD_LEFT);
                Log::info('Payment number: ' . $paymentNumber);

                // Créer le paiement
                $payment = Payment::create([
                    'student_id' => $student->id,
                    'registration_id' => $registration->id,
                    'payment_number' => $paymentNumber,
                    'payment_date' => now(),
                    'amount' => $amountPaid,
                    'payment_type' => 'tuition',
                    'recorded_by' => auth()->id(),
                ]);
                $description = "Paiement fiche inscription {$student->first_name} {$student->last_name} ({$student->matricule})";
                CashAccount::addIncome($amountPaid, 'Scolarité', $description, $payment->id);
                Log::info('Cash account updated');
            }

            

            // 6. Générer la fiche d'inscription PDF
            $pdfPath = $this->generateRegistrationForm($student, $registration, $program);
            $registration->document_path = $pdfPath;
            $registration->save();
            auth()->user()->logInscription($student, $registration, $amountPaid);
            // Tout s'est bien passé, on valide la transaction
            DB::commit();


            $this->closeRegistrationModal();
            session()->flash('success', 'Inscription effectuée avec succès ! Matricule: ' . $matricule);

        } catch (\Exception $e) {
            // Une erreur est survenue, on annule tout
            DB::rollBack();

            // Supprimer la photo si elle a été uploadée
            if ($photoPath && Storage::disk('public')->exists($photoPath)) {
                Storage::disk('public')->delete($photoPath);
            }

            session()->flash('error', 'Erreur lors de l\'inscription : ' . $e->getMessage());
        }
    }

    public function generateUniqueMatricule($programShortcode)
    {
        $maxAttempts = 10;
        $attempt = 0;

        do {
            $randomNumber = str_pad(random_int(0, 99999), 5, '0', STR_PAD_LEFT);
            $matricule = date('y') . $programShortcode . $randomNumber;
            $attempt++;

            if ($attempt >= $maxAttempts) {
                $matricule = date('y') . $programShortcode . time() . substr(uniqid(), -3);
                break;
            }

        } while (Student::where('matricule', $matricule)->exists());

        return $matricule;
    }

    public function generateRegistrationForm($student, $registration, $program)
    {

       $level = Level::find($registration->level_id);

        // Générer le QR code avec l'URL de vérification
        $secureQRData = generateRegistrationQRData($student, $registration, $program, $level);

        // Le QR code contient maintenant l'URL complète
        try {
            $qrCodeBase64 = 'data:image/png;base64,' . base64_encode(QrCode::format('svg')->size(80)->generate($secureQRData));
        } catch (\Exception $e) {
            $qrCodeBase64 = null;
            \Log::error('QR Code generation failed: ' . $e->getMessage());
        }

        $data = [
            'student' => $student,
            'registration' => $registration,
            'program' => $program,
            'level' => $level,
            'academic_year' => AcademicYear::find($registration->academic_year_id),
            'school' => \App\Models\School::first(),
            'date' => now(),
            'qrCodeBase64' => $qrCodeBase64,
        ];

        $pdf = Pdf::loadView('pdf.registration-form', $data);
        $filename = 'inscription_' . $student->matricule . '_' . date('Ymd_His') . '.pdf';
        $path = 'registration_forms/' . $filename;
        Storage::disk('public')->put($path, $pdf->output());

        return $path;
    }

    public function viewRegistrationForm($id)
    {
        $registration = Registration::with(['student', 'program', 'level', 'academicYear'])->findOrFail($id);

        if (!$registration->document_path || !Storage::disk('public')->exists($registration->document_path)) {
            // Régénérer le PDF si nécessaire
            $path = $this->generateRegistrationForm(
                $registration->student,
                $registration,
                $registration->program
            );
            $registration->document_path = $path;
            $registration->save();
        }

        return response()->download(Storage::disk('public')->path($registration->document_path));
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }

    public function closeDeleteModal()
    {
        $this->deleteId = null;
        $this->showDeleteModal = false;
    }

    public function delete()
    {
        $registration = Registration::findOrFail($this->deleteId);

        DB::beginTransaction();

        try {
            $student = $registration->student;
            $studentRegistrationsCount = Registration::where('student_id', $student->id)->count();

            // Supprimer le PDF
            if ($registration->document_path && Storage::disk('public')->exists($registration->document_path)) {
                Storage::disk('public')->delete($registration->document_path);
            }

            $registration->delete();

            // Si c'était la seule inscription, supprimer aussi l'étudiant
            if ($studentRegistrationsCount == 1) {
                if ($student->photo && Storage::disk('public')->exists($student->photo)) {
                    Storage::disk('public')->delete($student->photo);
                }
                $student->delete();
            }

            DB::commit();
            session()->flash('success', 'Inscription supprimée avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Erreur lors de la suppression : ' . $e->getMessage());
        }

        $this->closeDeleteModal();
    }

    public function render()
    {
        $query = Registration::with(['student', 'program', 'level', 'academicYear']);

        if ($this->search) {
            $query->where(function($q) {
                $q->whereHas('student', function($q2) {
                    $q2->where('first_name', 'like', '%' . $this->search . '%')
                      ->orWhere('last_name', 'like', '%' . $this->search . '%')
                      ->orWhere('matricule', 'like', '%' . $this->search . '%');
                })->orWhere('registration_number', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->programFilter) {
            $query->where('program_id', $this->programFilter);
        }

        if ($this->levelFilter) {
            $query->where('level_id', $this->levelFilter);
        }

        if ($this->yearFilter) {
            $query->where('academic_year_id', $this->yearFilter);
        }

        $registrations = $query->orderBy('id', 'desc')->paginate(15);

        $programs = Program::where('is_active', true)->orderBy('name')->get();
        $academicYears = AcademicYear::where('is_active', true)->orderBy('start_date', 'desc')->get();

        return view('livewire.registrations.registration-manager', [
            'registrations' => $registrations,
            'programs' => $programs,
            'academicYears' => $academicYears,
        ]);
    }
}
