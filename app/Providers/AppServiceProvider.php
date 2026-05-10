<?php

namespace App\Providers;

use App\Models\AcademicYear;
use App\Models\Assessment;
use App\Models\AssessmentRule;
use App\Models\Fee;
use App\Models\FeePayment;
use App\Models\FeeTransaction;
use App\Models\GradingScale;
use App\Models\ReportCard;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\SchoolUser;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use App\Models\Term;
use App\Models\User;
use App\Policies\AcademicYearPolicy;
use App\Policies\AssessmentPolicy;
use App\Policies\AssessmentRulePolicy;
use App\Policies\FeePaymentPolicy;
use App\Policies\FeePolicy;
use App\Policies\FeeTransactionPolicy;
use App\Policies\GradingScalePolicy;
use App\Policies\ReportCardPolicy;
use App\Policies\SchoolClassPolicy;
use App\Policies\SchoolPolicy;
use App\Policies\SchoolUserPolicy;
use App\Policies\StudentEnrollmentPolicy;
use App\Policies\StudentPolicy;
use App\Policies\SubjectPolicy;
use App\Policies\TeacherAssignmentPolicy;
use App\Policies\TeacherPolicy;
use App\Policies\TermPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(AcademicYear::class, AcademicYearPolicy::class);
        Gate::policy(Assessment::class, AssessmentPolicy::class);
        Gate::policy(AssessmentRule::class, AssessmentRulePolicy::class);
        Gate::policy(Fee::class, FeePolicy::class);
        Gate::policy(FeePayment::class, FeePaymentPolicy::class);
        Gate::policy(FeeTransaction::class, FeeTransactionPolicy::class);
        Gate::policy(GradingScale::class, GradingScalePolicy::class);
        Gate::policy(ReportCard::class, ReportCardPolicy::class);
        Gate::policy(School::class, SchoolPolicy::class);
        Gate::policy(SchoolClass::class, SchoolClassPolicy::class);
        Gate::policy(SchoolUser::class, SchoolUserPolicy::class);
        Gate::policy(Student::class, StudentPolicy::class);
        Gate::policy(StudentEnrollment::class, StudentEnrollmentPolicy::class);
        Gate::policy(Subject::class, SubjectPolicy::class);
        Gate::policy(Teacher::class, TeacherPolicy::class);
        Gate::policy(TeacherAssignment::class, TeacherAssignmentPolicy::class);
        Gate::policy(Term::class, TermPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
    }
}
