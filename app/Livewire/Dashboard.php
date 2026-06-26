<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Student;
use App\Models\Program;
use App\Models\Registration;
use App\Models\AcademicYear;
use App\Models\Schedule;
use App\Models\CourseLevel;
use App\Models\Grade;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class Dashboard extends Component
{
    public $totalStudents = 0;
    public $totalTeachers = 0;
    public $totalPrograms = 0;
    public $pendingSync = 0;
    public $recentRegistrations = [];
    public $todayCourses = [];
    public $totalPaymentsToday = 0;
    public $totalIncomeThisMonth = 0;
    public $pendingPayments = 0;
    public $averageGrade = 0;
    public $licenceExpired = false;

    public function mount()
    {
        $this->loadStats();
        $this->loadRecentRegistrations();
        $this->loadTeacherCourses();
        $this->loadFinanceStats();
    }

    public function loadStats()
    {
        $this->totalStudents = Student::count();
        $this->totalTeachers = \App\Models\User::where('role', 'teacher')->count();
        $this->totalPrograms = Program::where('is_active', true)->count();
        $this->pendingSync = 0; // À implémenter selon votre logique de sync

        // Vérifier la licence
        $licence = \App\Models\Licence::first();
        if ($licence && $licence->expires_at < now()) {
            $this->licenceExpired = true;
        }
    }

    public function loadRecentRegistrations()
    {
        $currentYear = AcademicYear::where('is_current', true)->first();

        $this->recentRegistrations = Registration::with(['student', 'program'])
            ->when($currentYear, function($query) use ($currentYear) {
                $query->where('academic_year_id', $currentYear->id);
            })
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
    }

    public function loadTeacherCourses()
    {
        $user = auth()->user();

        if ($user->isTeacher()) {
            // Récupérer les cours de l'enseignant pour aujourd'hui
            $today = now()->format('l');
            $todayLower = strtolower($today);
            //dd($todayLower);

            // Mapping des jours en anglais vers français
            $dayMapping = [
                'monday' => 'lundi',
                'tuesday' => 'mardi',
                'wednesday' => 'mercredi',
                'thursday' => 'jeudi',
                'friday' => 'vendredi',
                'saturday' => 'samedi',
                'sunday' => 'dimanche',
            ];

            $todayFrench = $dayMapping[$todayLower] ?? $todayLower;

            $currentYear = AcademicYear::where('is_current', true)->first();

            $this->todayCourses = Schedule::with(['courseLevel.course', 'level'])
                ->where('teacher_id', $user->id)
                ->where('academic_year_id', $currentYear?->id)
                ->where('day_of_week', $todayLower)
                ->orderBy('start_time')
                ->get()
                ->map(function($schedule) {
                    return [
                        'start' => $schedule->start_time,
                        'end' => $schedule->end_time,
                        'course_name' => $schedule->courseLevel?->course?->name ?? 'N/A',
                        'course_code' => $schedule->courseLevel?->course?->code ?? 'N/A',
                        'level_name' => $schedule->level?->program?->name ?? 'N/A',
                        'room' => $schedule->room,
                    ];
            });
        }
    }

    public function loadFinanceStats()
    {
        // Paiements du jour
        $this->totalPaymentsToday = Payment::whereDate('payment_date', now())->sum('amount');

        // Paiements du mois
        $this->totalIncomeThisMonth = Payment::whereYear('payment_date', now()->year)
            ->whereMonth('payment_date', now()->month)
            ->sum('amount');

        // Paiements en attente (inscriptions avec reste à payer > 0)
        $this->pendingPayments = Registration::where('remaining_amount', '>', 0)
            ->where('status', 'enrolled')
            ->count();
    }

    public function render()
    {
        return view('livewire.dashboard', [
            'user' => auth()->user(),
        ]);
    }
}
