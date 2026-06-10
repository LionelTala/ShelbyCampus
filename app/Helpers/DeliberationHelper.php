<?php

namespace App\Helpers;

use App\Models\Registration;
use App\Models\EvaluationGrid;
use App\Models\CourseLevel;
use App\Models\Grade;
use Illuminate\Support\Facades\DB;

class DeliberationHelper
{
    public static function calculateStudentResultsByPeriod($registrationId, $levelId, $period)
    {
        $registration = Registration::with(['student', 'level.program'])->find($registrationId);

        if (!$registration) {
            return null;
        }

        $level = $registration->level;
        $program = $level->program;

        // Récupérer les grilles du niveau pour cette période
        $grids = EvaluationGrid::where('level_id', $levelId)
            ->where('period', $period)
            ->get();

        $gridResults = [];
        $totalCredits = 0;
        $totalCreditsObtained = 0;
        $totalWeightedPoints = 0;
        $totalCoeff = 0;

        foreach ($grids as $grid) {
            $gridResult = self::calculateGridResultByPeriod($registrationId, $grid, $levelId, $period);
            $gridResults[] = $gridResult;
            $totalCredits += $gridResult['total_credits'];
            $totalCreditsObtained += $gridResult['credits_obtained'];
            $totalWeightedPoints += $gridResult['weighted_points'];
            $totalCoeff += $gridResult['total_coeff'];
        }

        $average = $totalCoeff > 0 ? round($totalWeightedPoints / $totalCoeff, 2) : null;

        // ============================================================
        // LOGIQUE DE DÉCISION BASÉE SUR LA RÈGLE DU NIVEAU
        // ============================================================
        $decision = 'failed';

        // Cas 1: Règle "minimum" (note minimale par matière)
        if ($level->validation_rule == 'minimum') {
            $allValid = true;
            $missingGrades = false;
            $totalCoursesCount = 0;
            $validCoursesCount = 0;

            foreach ($gridResults as $gridResult) {
                $courses = $gridResult['courses'];
                foreach ($courses as $course) {
                    $totalCoursesCount++;
                    $finalNote = $course->final_note ?? null;

                    // Si la matière n'a pas de note
                    if ($finalNote === null || !is_numeric($finalNote)) {
                        $missingGrades = true;
                        $allValid = false;
                    }
                    // Si la note est inférieure au seuil
                    elseif ($finalNote < $level->validation_threshold) {
                        $allValid = false;
                    }
                    // Note valide
                    else {
                        $validCoursesCount++;
                    }
                }
            }

            // Pour être admis : TOUTES les matières doivent avoir une note ET être ≥ seuil
            if ($allValid && !$missingGrades && $totalCoursesCount == $validCoursesCount) {
                $decision = 'admitted';
            }
        }
        // Cas 2: Règle "average" (moyenne générale)
        else {
            if ($average !== null && $average >= $level->validation_threshold) {
                $decision = 'admitted';
            }
        }

        // Diplômé si c'est le dernier niveau
        if ($decision === 'admitted' && $level->rank == $program->number_of_levels) {
            $decision = 'graduated';
        }

        return [
            'student' => $registration->student,
            'registration' => $registration,
            'level' => $level,
            'program' => $program,
            'period' => $period,
            'grids' => $gridResults,
            'total_credits' => $totalCredits,
            'total_credits_obtained' => $totalCreditsObtained,
            'average' => $average,
            'decision' => $decision,
        ];
    }

    public static function calculateGridResultByPeriod($registrationId, $grid, $levelId, $period)
    {
        // Récupérer les matières de cette grille pour la période donnée
        $courses = DB::table('evaluation_grid_courses as egc')
            ->join('course_level as cl', 'egc.course_level_id', '=', 'cl.id')
            ->join('courses as c', 'cl.course_id', '=', 'c.id')
            ->leftJoin('grades as g', function($join) use ($registrationId, $period) {
                $join->on('g.course_level_id', '=', 'cl.id')
                     ->where('g.registration_id', '=', $registrationId)
                     ->where('g.period', '=', $period);
            })
            ->where('egc.evaluation_grid_id', $grid->id)
            ->where('cl.level_id', $levelId)
            ->select(
                'c.code',
                'c.name as course_name',
                'cl.coefficient',
                'egc.credit',
                'egc.min_note',
                'g.cc_note',
                'g.exam_note',
                'g.final_note'
            )
            ->get();

        $totalCredits = 0;
        $creditsObtained = 0;
        $totalWeightedPoints = 0;
        $totalCoeff = 0;

        foreach ($courses as $course) {
            $totalCredits += (float)($course->credit ?? 0);
            $totalCoeff += (float)($course->coefficient ?? 1);

            $finalNote = $course->final_note ?? null;

            if ($finalNote !== null && is_numeric($finalNote)) {
                $totalWeightedPoints += (float)$finalNote * (float)($course->coefficient ?? 1);

                $modulationThreshold = $grid->modulation_threshold ?? 8;
                if ($finalNote >= $modulationThreshold) {
                    $creditsObtained += (float)($course->credit ?? 0);
                }
            }
        }

        $average = $totalCoeff > 0 ? round($totalWeightedPoints / $totalCoeff, 2) : null;

        return [
            'id' => $grid->id,
            'code' => $grid->code ?? '',
            'name' => $grid->name ?? '',
            'level_id' => $grid->level_id,
            'period' => $period,
            'passing_threshold' => $grid->passing_threshold ?? 10,
            'modulation_threshold' => $grid->modulation_threshold ?? 8,
            'courses' => $courses,
            'average' => $average,
            'total_credits' => $totalCredits,
            'credits_obtained' => $creditsObtained,
            'weighted_points' => $totalWeightedPoints,
            'total_coeff' => $totalCoeff,
        ];
    }
}
