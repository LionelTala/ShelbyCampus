<?php

namespace App\Livewire\Payments;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Student;
use App\Models\Registration;
use App\Models\Payment;
use App\Models\AcademicYear;
use App\Models\CashAccount;
use App\Models\AccountTransaction;
use App\Traits\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Carbon\Carbon;

class PaymentManager extends Component
{
    use WithPagination, Notifiable;

    public $showPaymentModal = false;
    public $showDeleteModal = false;
    public $deleteId = null;

    // Filtres
    public $search = '';
    public $studentSearch = '';
    public $selectedStudentId = null;
    public $searchResults = [];
    public $showResults = false;

    // Formulaire
    public $amount;

    public $studentName = '';
    public $studentMatricule = '';
    public $studentProgram = '';
    public $studentLevel = '';
    public $remainingAmount = 0;
    public $totalPaid = 0;
    public $registration_id;

    protected $rules = [
        'selectedStudentId' => 'required|exists:students,id',
        'amount' => 'required|integer|min:100',
    ];

    public function mount()
    {
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->selectedStudentId = null;
        $this->amount = null;
        $this->studentName = '';
        $this->studentMatricule = '';
        $this->studentProgram = '';
        $this->studentLevel = '';
        $this->remainingAmount = 0;
        $this->totalPaid = 0;
        $this->registration_id = null;
        $this->studentSearch = '';
        $this->searchResults = [];
        $this->showResults = false;
    }

    public function openPaymentModal()
    {
        $this->resetForm();
        $this->showPaymentModal = true;
    }

    public function closePaymentModal()
    {
        $this->showPaymentModal = false;
        $this->resetForm();
    }

    public function updatedStudentSearch()
    {
        if (strlen($this->studentSearch) >= 2) {
            $currentYear = AcademicYear::where('is_current', true)->first();

            $this->searchResults = Student::where('status', 'active')
                ->where(function($q) {
                    $q->where('first_name', 'like', '%' . $this->studentSearch . '%')
                      ->orWhere('last_name', 'like', '%' . $this->studentSearch . '%')
                      ->orWhere('matricule', 'like', '%' . $this->studentSearch . '%');
                })
                ->limit(10)
                ->get()
                ->map(function($student) use ($currentYear) {
                    $registration = Registration::where('student_id', $student->id)
                        ->where('academic_year_id', $currentYear?->id)
                        ->first();

                    return [
                        'id' => $student->id,
                        'name' => $student->first_name . ' ' . $student->last_name,
                        'matricule' => $student->matricule,
                        'program' => $registration?->program->name ?? 'Non inscrit',
                        'level' => $registration?->level->name ?? '-',
                        'has_registration' => !is_null($registration),
                    ];
                });
            $this->showResults = true;
        } else {
            $this->searchResults = [];
            $this->showResults = false;
        }
    }

    public function selectStudent($id)
    {
        $this->selectedStudentId = $id;
        $student = Student::find($id);

        if ($student) {
            $this->studentName = $student->first_name . ' ' . $student->last_name;
            $this->studentMatricule = $student->matricule;

            $currentYear = AcademicYear::where('is_current', true)->first();
            $registration = Registration::where('student_id', $id)
                ->where('academic_year_id', $currentYear?->id)
                ->first();

            if ($registration) {
                $this->registration_id = $registration->id;
                $this->totalPaid = $registration->amount_paid;
                $this->remainingAmount = $registration->remaining_amount;
                if ($this->remainingAmount < 0) $this->remainingAmount = 0;

                $this->studentProgram = $registration->program->name ?? '';
                $this->studentLevel = $registration->level->name ?? '';

                Log::info('=== SELECT STUDENT ===');
                Log::info('Student: ' . $this->studentName);
                Log::info('Matricule: ' . $this->studentMatricule);
                Log::info('Registration ID: ' . $this->registration_id);
                Log::info('Total paid (amount_paid): ' . $this->totalPaid);
                Log::info('Remaining: ' . $this->remainingAmount);
            } else {
                $this->registration_id = null;
                $this->totalPaid = 0;
                $this->remainingAmount = 0;
                $this->studentProgram = 'Non inscrit cette année';
                $this->studentLevel = '-';

                Log::warning('No registration found for student: ' . $this->studentMatricule);
            }
        }

        $this->studentSearch = '';
        $this->searchResults = [];
        $this->showResults = false;
    }

    public function store()
    {
        Log::info('=== STORE PAYMENT START ===');

        try {
            Log::info('Validation des règles...');
            $this->validate();
            Log::info('Validation OK');
        } catch (\Exception $e) {
            Log::error('Validation error: ' . $e->getMessage());
            session()->flash('error', 'Erreur de validation: ' . $e->getMessage());
            return;
        }

        if (!$this->registration_id) {
            Log::error('No registration_id found');
            session()->flash('error', 'Aucune inscription trouvée pour cet étudiant cette année.');
            return;
        }

        Log::info('Registration ID: ' . $this->registration_id);
        Log::info('Amount: ' . $this->amount);

        DB::beginTransaction();

        try {
            $student = Student::find($this->selectedStudentId);
            if (!$student) {
                throw new \Exception('Étudiant non trouvé');
            }
            Log::info('Student found: ' . $student->first_name . ' ' . $student->last_name);

            $registration = Registration::find($this->registration_id);
            if (!$registration) {
                throw new \Exception('Inscription non trouvée');
            }
            Log::info('Registration found - amount_paid: ' . $registration->amount_paid . ', remaining: ' . $registration->remaining_amount);

            // Vérifier que le montant ne dépasse pas le reste à payer
            if ($this->amount > $registration->remaining_amount && $registration->remaining_amount > 0) {
                Log::warning('Amount exceeds remaining: ' . $this->amount . ' > ' . $registration->remaining_amount);
                session()->flash('error', 'Le montant dépasse le reste à payer (' . number_format($registration->remaining_amount, 0, ',', ' ') . ' FCFA)');
                return;
            }

            // Générer le numéro de paiement
            $paymentNumber = 'PAY-' . date('Y') . '-' . str_pad((Payment::max('id') ?? 0) + 1, 6, '0', STR_PAD_LEFT);
            Log::info('Payment number: ' . $paymentNumber);

            // Créer le paiement
            $payment = Payment::create([
                'student_id' => $this->selectedStudentId,
                'registration_id' => $this->registration_id,
                'payment_number' => $paymentNumber,
                'payment_date' => now(),
                'amount' => $this->amount,
                'payment_type' => 'tuition',
                'recorded_by' => auth()->id(),
            ]);
            Log::info('Payment created, ID: ' . $payment->id);

            // Mettre à jour le solde de l'inscription
            $newTotalPaid = $registration->amount_paid + $this->amount;
            $newRemaining = $registration->remaining_amount - $this->amount;
            if ($newRemaining < 0) $newRemaining = 0;

            Log::info('Update registration - newTotalPaid: ' . $newTotalPaid . ', newRemaining: ' . $newRemaining);

            $registration->update([
                'amount_paid' => $newTotalPaid,
                'remaining_amount' => $newRemaining,
                'payment_status' => $newRemaining <= 0 ? 'paid' : 'partial',
            ]);

            // Ajouter la transaction comptable
            $description = "Paiement reçu de {$student->first_name} {$student->last_name} ({$student->matricule})";
            CashAccount::addIncome($this->amount, 'Scolarité', $description, $payment->id);
            Log::info('Cash account updated');

            // Générer le reçu PDF
            $receiptPath = $this->generateReceipt($payment, $student, $registration);
            $payment->receipt_path = $receiptPath;
            $payment->save();
            Log::info('Receipt generated: ' . $receiptPath);

            // Notification
            $this->logPayment($student, $this->amount, 'tuition', $paymentNumber);

            DB::commit();
            Log::info('=== STORE PAYMENT SUCCESS ===');

            $this->closePaymentModal();
            session()->flash('success', 'Paiement enregistré avec succès ! Reçu: ' . $paymentNumber);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('=== STORE PAYMENT ERROR ===');
            Log::error('Error message: ' . $e->getMessage());
            Log::error('Error file: ' . $e->getFile());
            Log::error('Error line: ' . $e->getLine());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            session()->flash('error', 'Erreur: ' . $e->getMessage());
        }
    }

   public function generateReceipt($payment, $student, $registration)
{
    try {
        // Récupérer le programme et le niveau depuis la registration
        $program = $registration->program;
        $level = $registration->level;

        // Appeler generateSecureQRData avec les 4 paramètres
        // Remplacer l'ancien appel par :
        $secureUrl = generatePaymentQRData($payment, $student, $registration);

        // Générer le QR code avec l'URL
        $qrCodeBase64 = 'data:image/png;base64,' . base64_encode(QrCode::format('svg')->size(70)->generate($secureUrl));

        $school = \App\Models\School::first();

        $data = [
            'payment' => $payment,
            'student' => $student,
            'registration' => $registration,
            'school' => $school,
            'qrCodeBase64' => $qrCodeBase64,
            'date' => now(),
        ];

        $pdf = Pdf::loadView('pdf.payment-receipt', $data);

        if (!Storage::disk('public')->exists('receipts')) {
            Storage::disk('public')->makeDirectory('receipts');
        }

        $filename = 'recu_' . $payment->payment_number . '_' . date('Ymd_His') . '.pdf';
        $path = 'receipts/' . $filename;
        Storage::disk('public')->put($path, $pdf->output());

        return $path;

    } catch (\Exception $e) {
        Log::error('PDF generation error: ' . $e->getMessage());
        return null;
    }
}

    public function downloadReceipt($id)
    {
        $payment = Payment::findOrFail($id);

        if (!$payment->receipt_path || !Storage::disk('public')->exists($payment->receipt_path)) {
            $student = $payment->student;
            $registration = $payment->registration;
            $path = $this->generateReceipt($payment, $student, $registration);
            $payment->receipt_path = $path;
            $payment->save();
        }

        return response()->download(Storage::disk('public')->path($payment->receipt_path));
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
        $payment = Payment::findOrFail($this->deleteId);

        DB::beginTransaction();

        try {
            $registration = $payment->registration;

            $newTotalPaid = $registration->amount_paid - $payment->amount;
            $newRemaining = $registration->remaining_amount + $payment->amount;
            if ($newRemaining < 0) $newRemaining = 0;

            $registration->update([
                'amount_paid' => $newTotalPaid,
                'remaining_amount' => $newRemaining,
                'payment_status' => $newRemaining <= 0 ? 'paid' : ($newTotalPaid > 0 ? 'partial' : 'pending'),
            ]);

            $transaction = AccountTransaction::where('payment_id', $payment->id)->first();
            if ($transaction) {
                $account = CashAccount::first();
                if ($account) {
                    $newBalance = $account->balance - $payment->amount;
                    $newTotalIncome = $account->total_income - $payment->amount;
                    $account->update([
                        'balance' => $newBalance,
                        'total_income' => $newTotalIncome,
                    ]);
                }
                $transaction->delete();
            }

            if ($payment->receipt_path && Storage::disk('public')->exists($payment->receipt_path)) {
                Storage::disk('public')->delete($payment->receipt_path);
            }

            $payment->delete();

            DB::commit();
            session()->flash('success', 'Paiement supprimé avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Erreur: ' . $e->getMessage());
        }

        $this->closeDeleteModal();
    }

    public function render()
    {
        $query = Payment::with(['student', 'registration', 'recorder']);

        if ($this->search) {
            $query->where(function($q) {
                $q->whereHas('student', function($q2) {
                    $q2->where('first_name', 'like', '%' . $this->search . '%')
                      ->orWhere('last_name', 'like', '%' . $this->search . '%')
                      ->orWhere('matricule', 'like', '%' . $this->search . '%');
                })->orWhere('payment_number', 'like', '%' . $this->search . '%');
            });
        }

        $payments = $query->orderBy('id', 'desc')->paginate(15);

        return view('livewire.payments.payment-manager', [
            'payments' => $payments,
        ]);
    }
}
