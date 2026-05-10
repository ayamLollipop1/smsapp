<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\ReportCard;
use App\Models\StudentEnrollment;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\Request;

class ReportCardPrintController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, ReportCard $reportCard): View
    {
        abort_unless($request->user() instanceof User, 403);
        abort_unless($this->canPrint($request->user(), $reportCard), 403);

        $reportCard->load([
            'school',
            'studentEnrollment.student',
            'studentEnrollment.schoolClass',
            'studentEnrollment.academicYear',
            'studentEnrollment.term',
            'studentEnrollment.assessments.assessmentRule',
            'studentEnrollment.assessments.subject',
        ]);

        $assessments = $reportCard->studentEnrollment->assessments
            ->sortBy('subject.name')
            ->values();
        $components = $assessments
            ->flatMap(fn (Assessment $assessment): array => $assessment->continuous_assessment_scores ?? [])
            ->mapWithKeys(fn (array $score): array => [
                (string) $score['key'] => (string) ($score['label'] ?? str((string) $score['key'])->replace('_', ' ')->title()),
            ])
            ->all();

        return view('report-cards.print', [
            'reportCard' => $reportCard,
            'assessments' => $assessments,
            'components' => $components,
            'showComponents' => $request->boolean('show_components'),
            'showCaPercentage' => $request->boolean('show_ca_percentage'),
            'showExamRaw' => $request->boolean('show_exam_raw'),
        ]);
    }

    private function canPrint(User $user, ReportCard $reportCard): bool
    {
        if ($user->is_owner) {
            return true;
        }

        if ($user->schools()
            ->where('schools.id', $reportCard->school_id)
            ->wherePivot('role', 'headteacher')
            ->exists()) {
            return true;
        }

        return $user->schools()
            ->where('schools.id', $reportCard->school_id)
            ->wherePivot('role', 'teacher')
            ->exists()
            && $this->teacherCanAccessReportCard($user, $reportCard);
    }

    private function teacherCanAccessReportCard(User $user, ReportCard $reportCard): bool
    {
        $reportCard->loadMissing('studentEnrollment');

        return $reportCard->studentEnrollment !== null
            && StudentEnrollment::query()
                ->whereExists(function (QueryBuilder $query) use ($user, $reportCard): void {
                    $query
                        ->selectRaw('1')
                        ->from('teacher_assignments')
                        ->join('teachers', 'teachers.id', '=', 'teacher_assignments.teacher_id')
                        ->where('teachers.user_id', $user->id)
                        ->where('teacher_assignments.school_class_id', $reportCard->studentEnrollment->school_class_id)
                        ->where('teacher_assignments.academic_year_id', $reportCard->studentEnrollment->academic_year_id);
                })
                ->whereKey($reportCard->student_enrollment_id)
                ->exists();
    }
}
