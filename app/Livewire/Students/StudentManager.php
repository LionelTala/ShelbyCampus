<?php

namespace App\Livewire\Students;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Student;
use App\Models\Program;
use App\Models\Level;
use App\Models\Registration;
use App\Models\AcademicYear;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\DB;

class StudentManager extends Component
{
    use WithPagination, WithFileUploads;

    // Filtres
    public $search = '';
    public $programFilter = '';
    public $levelFilter = '';
    public $statusFilter = '';

    // Formulaire étudiant
    public $studentId;
    public $first_name;
    public $last_name;
    public $birth_date;
    public $birth_place;
    public $phone;
    public $email;
    public $address;
    public $photo;
    public $existingPhoto;
    public $parent_name;
    public $parent_phone;
    public $status;
    public $region;
    public $sexe;
    public $num_cni;
    public $nationalite;

    // États des modals
    public $showViewModal = false;
    public $showEditModal = false;
    public $showDeleteModal = false;
    public $viewingStudent = null;
    public $deleteId = null;

    protected $rules = [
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
        'region'=>'nullable|string|max:255',
        'status' => 'required|in:pending,active,archived,graduated,expelled',
    ];

    protected function rulesForUpdate()
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'birth_date' => 'required|date|before:today',
            'birth_place' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255' ,
            'address' => 'nullable|string|max:500',
            'photo' => 'nullable|image|max:2048',
            'parent_name' => 'nullable|string|max:255',
            'parent_phone' => 'nullable|string|max:20',
            'sexe' => 'required|string',
            'nationalite' => 'required',
            'num_cni'=> 'nullable|string|max:255',
            'region'=>'nullable|string|max:255',
            'status' => 'required|in:pending,active,archived,graduated,expelled',
        ];
    }

    public function mount()
    {
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->studentId = null;
        $this->first_name = '';
        $this->last_name = '';
        $this->birth_date = '';
        $this->birth_place = '';
        $this->phone = '';
        $this->email = '';
        $this->address = '';
        $this->photo = null;
        $this->existingPhoto = null;
        $this->parent_name = '';
        $this->parent_phone = '';
        $this->region = '';
        $this->num_cni = '';
        $this->sexe = '';
        $this->nationalite ='';
        $this->status = 'active';
    }

    public function openViewModal($id)
    {
        $this->viewingStudent = Student::with(['registrations.program', 'registrations.level', 'registrations.academicYear'])
            ->findOrFail($id);
        $this->showViewModal = true;
    }

    public function closeViewModal()
    {
        $this->showViewModal = false;
        $this->viewingStudent = null;
    }

    public function openEditModal($id)
    {
        $student = Student::findOrFail($id);
        $this->studentId = $student->id;
        $this->first_name = $student->first_name;
        $this->last_name = $student->last_name;
        $this->birth_date = $student->birth_date->format('Y-m-d');
        $this->birth_place = $student->birth_place;
        $this->phone = $student->phone;
        $this->email = $student->email;
        $this->address = $student->address;
        $this->existingPhoto = $student->photo;
        $this->parent_name = $student->parent_name;
        $this->parent_phone = $student->parent_phone;
        $this->region = $student->region;
        $this->num_cni = $student->num_cni;
        $this->sexe = $student->sexe;
        $this->nationalite = $student->nationalite;
        $this->status = $student->status;
        $this->showEditModal = true;
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->resetForm();
    }

    public function update()
    {
        $this->validate($this->rulesForUpdate());

        $student = Student::findOrFail($this->studentId);

        $photoPath = $this->existingPhoto;
        if ($this->photo) {
            if ($photoPath && Storage::disk('public')->exists($photoPath)) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $this->photo->store('students', 'public');
        }

        $student->update([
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
            'sexe' => $this->sexe,
            'nationalite' => $this->nationalite,
            'num_cni' => $this->num_cni,
            'region' => $this->region,
            'status' => $this->status,
        ]);

        $this->closeEditModal();
        session()->flash('success', 'Étudiant modifié avec succès !');
    }

    public function openDeleteModal($id)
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
        $student = Student::findOrFail($this->deleteId);

        if ($student->photo && Storage::disk('public')->exists($student->photo)) {
            Storage::disk('public')->delete($student->photo);
        }

        $student->delete();

        $this->closeDeleteModal();
        session()->flash('success', 'Étudiant supprimé avec succès !');
    }

    // Génération des documents individuels
    public function generateStudentCard($id)
    {
        $student = Student::with(['registrations.program', 'registrations.level'])->findOrFail($id);
        $currentRegistration = $student->registrations()->whereHas('academicYear', function($q) {
            $q->where('is_current', true);
        })->first();

        $secureQrUrl = generateStudentCardQRData($student, $currentRegistration);
        $qrCodeBase64 = 'data:image/png;base64,' . base64_encode(QrCode::format('svg')->size(45)->generate($secureQrUrl));

        $data = [
            'student' => $student,
            'registration' => $currentRegistration,
            'school' => \App\Models\School::first(),
            'date' => now(),
            'qrCodeBase64' => $qrCodeBase64,
        ];

        $pdf = Pdf::loadView('pdf.student-card', $data);
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'carte_' . $student->matricule . '.pdf');
    }

    public function generateCertificate($id)
    {
        $student = Student::with(['registrations.program', 'registrations.level', 'registrations.academicYear'])->findOrFail($id);
        $currentRegistration = $student->registrations()->whereHas('academicYear', function($q) {
            $q->where('is_current', true);
        })->first();

        $school = \App\Models\School::first();

        $secureQrUrl = generateCertificateQRData($student, $currentRegistration, $school);
        $qrCodeBase64 = 'data:image/png;base64,' . base64_encode(QrCode::format('svg')->size(70)->generate($secureQrUrl));

        $data = [
            'student' => $student,
            'registration' => $currentRegistration,
            'school' => $school,
            'date' => now(),
            'qrCodeBase64' => $qrCodeBase64,
        ];

        $pdf = Pdf::loadView('pdf.certificate', $data);
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'certificat_' . $student->matricule . '.pdf');
    }

    // Génération des documents par niveau
    public function generateLevelStudentCards()
    {
        if (!$this->levelFilter) {
            session()->flash('error', 'Veuillez sélectionner un niveau');
            return;
        }

        $students = $this->getFilteredStudents()->get();
        $level = Level::find($this->levelFilter);

        $studentsWithQr = $students->map(function($student) use ($level) {
            $registration = $student->registrations()->where('level_id', $level->id)->first();
            $secureQrUrl = generateStudentCardQRData($student, $registration);
            $qrCodeBase64 = 'data:image/png;base64,' . base64_encode(QrCode::format('svg')->size(40)->generate($secureQrUrl));

            return [
                'student' => $student,
                'qrCodeBase64' => $qrCodeBase64,
            ];
        });

        $data = [
            'studentsWithQr' => $studentsWithQr,
            'level' => $level,
            'school' => \App\Models\School::first(),
            'date' => now(),
        ];

        $pdf = Pdf::loadView('pdf.level-student-cards', $data);
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'cartes_' . $level->name . '.pdf');
    }

    public function generateLevelCertificates()
    {
        if (!$this->levelFilter) {
            session()->flash('error', 'Veuillez sélectionner un niveau');
            return;
        }

        $school = \App\Models\School::first();
        $students = $this->getFilteredStudents()->get();
        $level = Level::find($this->levelFilter);

        $studentsWithQr = $students->map(function($student) use ($level, $school) {
            $registration = $student->registrations()->where('level_id', $level->id)->first();
            $secureQrUrl = generateCertificateQRData($student, $registration, $school);
            $qrCodeBase64 = 'data:image/png;base64,' . base64_encode(QrCode::format('svg')->size(55)->generate($secureQrUrl));

            return [
                'student' => $student,
                'registration' => $registration,
                'qrCodeBase64' => $qrCodeBase64,
            ];
        });

        $data = [
            'studentsWithQr' => $studentsWithQr,
            'level' => $level,
            'school' => $school,
            'date' => now(),
        ];

        $pdf = Pdf::loadView('pdf.level-certificates', $data);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'certificats_' . $level->name . '.pdf');
    }

    public function exportList()
    {
        $students = $this->getFilteredStudents()->get();
        $data = [
            'students' => $students,
            'school' => \App\Models\School::first(),
            'date' => now(),
            'filters' => [
                'program' => $this->programFilter ? Program::find($this->programFilter)?->name : 'Tous',
                'level' => $this->levelFilter ? Level::find($this->levelFilter)?->name : 'Tous',
            ]
        ];

        $pdf = Pdf::loadView('pdf.student-list', $data);
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'liste_etudiants.pdf');
    }

    private function getFilteredStudents()
    {
        $query = Student::query();

        if ($this->search) {
            $query->where(function($q) {
                $q->where('first_name', 'like', '%' . $this->search . '%')
                  ->orWhere('last_name', 'like', '%' . $this->search . '%')
                  ->orWhere('matricule', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        if ($this->programFilter || $this->levelFilter) {
            $query->whereHas('registrations', function($q) {
                if ($this->programFilter) {
                    $q->where('program_id', $this->programFilter);
                }
                if ($this->levelFilter) {
                    $q->where('level_id', $this->levelFilter);
                }
                $q->whereHas('academicYear', function($y) {
                    $y->where('is_current', true);
                });
            });
        }

        // ─── TRI ALPHABÉTIQUE PAR DÉFAUT POUR TOUS LES EXPORTS ───
        return $query->orderBy('last_name', 'asc')->orderBy('first_name', 'asc');
    }
    public function generateFinancialReport()
{
    $school = \App\Models\School::first();
    $currentYear = AcademicYear::where('is_current', true)->first();

    if (!$currentYear) {
        session()->flash('error', 'Aucune année académique active définie.');
        return;
    }

    // 1. Récupération des filières (Toutes ou une seule selon le filtre actuel)
    $programQuery = Program::where('is_active', true);
    if ($this->programFilter) {
        $programQuery->where('id', $this->programFilter);
    }
    $programs = $programQuery->orderBy('name')->get();

    $reportData = [];
    $grandTotalPaid = 0;
    $grandTotalRemaining = 0;
    $grandTotalExpected = 0;

    // 2. Structuration des données par filière et par niveau
    foreach ($programs as $program) {
        $programData = [
            'program_name' => $program->name,
            'students' => [],
            'total_paid' => 0,
            'total_remaining' => 0,
            'total_expected' => 0,
        ];

        // On récupère les inscriptions de cette filière pour l'année en cours
        // Triées par ordre alphabétique du nom de l'étudiant
        $registrations = Registration::with(['student', 'level'])
            ->where('program_id', $program->id)
            ->where('academic_year_id', $currentYear->id)
            ->whereHas('student', function($q) {
                if ($this->search) {
                    $q->where('first_name', 'like', '%' . $this->search . '%')
                      ->orWhere('last_name', 'like', '%' . $this->search . '%')
                      ->orWhere('matricule', 'like', '%' . $this->search . '%');
                }
                if ($this->statusFilter) {
                    $q->where('status', $this->statusFilter);
                }
            })
            ->join('students', 'registrations.student_id', '=', 'students.id')
            ->orderBy('students.last_name', 'asc')
            ->orderBy('students.first_name', 'asc')
            ->select('registrations.*') // Évite la collision d'ID
            ->get();

        foreach ($registrations as $reg) {
            $expected = $reg->amount_paid + ($reg->remaining_amount ?? 0);

            // Détermination humaine du statut de paiement
            $solvability = 'Insolvable';
            if ($reg->payment_status === 'paid') {
                $solvability = 'Déjà payé';
            } elseif ($reg->payment_status === 'partial') {
                $solvability = 'Partiel';
            }

            $programData['students'][] = [
                'matricule' => $reg->student->matricule,
                'name' => strtoupper($reg->student->last_name) . ' ' . $reg->student->first_name,
                'level' => $reg->level->name,
                'amount_paid' => $reg->amount_paid,
                'remaining_amount' => $reg->remaining_amount ?? 0,
                'total_expected' => $expected,
                'solvability' => $solvability
            ];

            // Cumul des sous-totaux de la filière
            $programData['total_paid'] += $reg->amount_paid;
            $programData['total_remaining'] += ($reg->remaining_amount ?? 0);
            $programData['total_expected'] += $expected;
        }

        // Si la filière contient des étudiants (ou si on a forcé le filtre), on l'ajoute au rapport
        if (count($programData['students']) > 0 || $this->programFilter) {
            $reportData[] = $programData;

            // Cumul du grand résumé final
            $grandTotalPaid += $programData['total_paid'];
            $grandTotalRemaining += $programData['total_remaining'];
            $grandTotalExpected += $programData['total_expected'];
        }
    }

    $data = [
        'school' => $school,
        'academicYear' => $currentYear,
        'date' => now(),
        'reportData' => $reportData,
        'grandTotalPaid' => $grandTotalPaid,
        'grandTotalRemaining' => $grandTotalRemaining,
        'grandTotalExpected' => $grandTotalExpected,
        'isSingleProgram' => !empty($this->programFilter)
    ];

    $pdf = Pdf::loadView('pdf.financial-report', $data);

    $filename = $this->programFilter
        ? 'etat_financier_' . str_replace(' ', '_', strtolower($programs->first()->name)) . '.pdf'
        : 'etat_financier_global.pdf';

    return response()->streamDownload(function () use ($pdf) {
        echo $pdf->output();
    }, $filename);
}

    public function render()
    {
        // getFilteredStudents() appliquant déjà le tri alphabétique ascendant, le tableau de bord Livewire suit la règle
        $students = $this->getFilteredStudents()->paginate(15);
        $programs = Program::where('is_active', true)->orderBy('name')->get();

        $levels = collect();
        if ($this->programFilter) {
            $levels = Level::where('program_id', $this->programFilter)
                ->where('is_active', true)
                ->orderBy('rank')
                ->get();
        }

        $statuses = [
            'pending' => 'En attente',
            'active' => 'Actif',
            'archived' => 'Archivé',
            'graduated' => 'Diplômé',
            'expelled' => 'Exclu',
        ];

        return view('livewire.students.student-manager', [
            'students' => $students,
            'programs' => $programs,
            'levels' => $levels,
            'statuses' => $statuses,
        ]);
    }
}
