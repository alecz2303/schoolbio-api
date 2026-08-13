<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\School;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function index(
        Request $request,
        AcademicPeriod $period
    ): View {
        $school = $this->getSchool();

        abort_unless(
            $period->school_id === $school->id,
            404
        );

        $groups = Group::query()
            ->where('school_id', $school->id)
            ->where('active', true)
            ->orderBy('name')
            ->get();

        /*
        * Periodo anterior.
        */
        $previousPeriod = AcademicPeriod::query()
            ->where('school_id', $school->id)
            ->where('id', '!=', $period->id)
            ->where(
                'start_date',
                '<',
                $period->start_date
            )
            ->orderByDesc('start_date')
            ->first();

        /*
        * Consulta base de alumnos activos.
        */
        $query = Student::query()
            ->where(
                'school_id',
                $school->id
            )
            ->where(
                function ($studentQuery)
                    use ($period) {

                    /*
                    * Alumnos normalmente activos.
                    */
                    $studentQuery
                        ->where(
                            'active',
                            true
                        )

                        /*
                        * O alumnos que tienen un
                        * registro de baja en este
                        * mismo periodo.
                        */
                        ->orWhereHas(
                            'enrollments',
                            function ($enrollmentQuery)
                                use ($period) {

                                $enrollmentQuery
                                    ->where(
                                        'academic_period_id',
                                        $period->id
                                    )
                                    ->whereIn(
                                        'status',
                                        [
                                            'temporary_leave',
                                            'withdrawn',
                                        ]
                                    );
                            }
                        );
                }
            )
            ->with([
                /*
                * Inscripción del periodo actual.
                */
                'enrollments' => function ($enrollmentQuery)
                    use ($period) {

                    $enrollmentQuery
                        ->where(
                            'academic_period_id',
                            $period->id
                        )
                        ->with('group');
                },
            ]);

        /*
        * Búsqueda.
        */
        if ($request->filled('search')) {
            $search =
                trim($request->search);

            $query->where(
                function ($studentQuery) use ($search) {

                    $studentQuery
                        ->where(
                            'full_name',
                            'like',
                            "%{$search}%"
                        )
                        ->orWhere(
                            'enrollment',
                            'like',
                            "%{$search}%"
                        );
                }
            );
        }

        /*
        * Grupo actual.
        *
        * group_id = número
        * → alumnos inscritos en ese grupo.
        *
        * group_id = none
        * → alumnos sin inscripción
        *   en el periodo actual.
        */
        if ($request->filled('group_id')) {

            if ($request->group_id === 'none') {

                $query->whereDoesntHave(
                    'enrollments',
                    function ($enrollmentQuery)
                        use ($period) {

                        $enrollmentQuery
                            ->where(
                                'academic_period_id',
                                $period->id
                            );
                    }
                );

            } else {

                $groupId =
                    $request->integer('group_id');

                $query->whereHas(
                    'enrollments',
                    function ($enrollmentQuery)
                        use ($period, $groupId) {

                        $enrollmentQuery
                            ->where(
                                'academic_period_id',
                                $period->id
                            )
                            ->where(
                                'group_id',
                                $groupId
                            );
                    }
                );
            }
        }

        /*
        * Grupo anterior.
        */
        if (
            $request->filled('previous_group_id') &&
            $previousPeriod
        ) {
            if (
                $request->previous_group_id === 'none'
            ) {
                $query->whereDoesntHave(
                    'enrollments',
                    function ($enrollmentQuery)
                        use ($previousPeriod) {

                        $enrollmentQuery
                            ->where(
                                'academic_period_id',
                                $previousPeriod->id
                            );
                    }
                );
            } else {
                $previousGroupId =
                    $request->integer(
                        'previous_group_id'
                    );

                $query->whereHas(
                    'enrollments',
                    function ($enrollmentQuery)
                        use (
                            $previousPeriod,
                            $previousGroupId
                        ) {

                        $enrollmentQuery
                            ->where(
                                'academic_period_id',
                                $previousPeriod->id
                            )
                            ->where(
                                'group_id',
                                $previousGroupId
                            );
                    }
                );
            }
        }

        /*
        * Estado de inscripción.
        */
        if ($request->filled('status')) {

            if ($request->status === 'enrolled') {

                $query->whereHas(
                    'enrollments',
                    function ($enrollmentQuery)
                        use ($period) {

                        $enrollmentQuery
                            ->where(
                                'academic_period_id',
                                $period->id
                            )
                            ->where(
                                'status',
                                'active'
                            );
                    }
                );
            }

            if ($request->status === 'not_enrolled') {

                $query->whereDoesntHave(
                    'enrollments',
                    function ($enrollmentQuery)
                        use ($period) {

                        $enrollmentQuery
                            ->where(
                                'academic_period_id',
                                $period->id
                            )
                            ->where(
                                'status',
                                'active'
                            );
                    }
                );
            }

            if ($request->status === 'temporary_leave') {

                $query->whereHas(
                    'enrollments',
                    function ($enrollmentQuery)
                        use ($period) {

                        $enrollmentQuery
                            ->where(
                                'academic_period_id',
                                $period->id
                            )
                            ->where(
                                'status',
                                'temporary_leave'
                            );
                    }
                );
            }


            if ($request->status === 'withdrawn') {

                $query->whereHas(
                    'enrollments',
                    function ($enrollmentQuery)
                        use ($period) {

                        $enrollmentQuery
                            ->where(
                                'academic_period_id',
                                $period->id
                            )
                            ->where(
                                'status',
                                'withdrawn'
                            );
                    }
                );
            }
        }

        $students = $query
            ->orderBy('full_name')
            ->paginate(30)
            ->withQueryString();

        /*
        * Cargamos:
        *
        * - inscripción actual
        * - inscripción del periodo anterior
        */
        foreach ($students as $student) {

            $student->period_enrollment =
                $student->enrollments
                    ->firstWhere(
                        'status',
                        'active'
                    );

            $student->period_record =
                $student->enrollments
                    ->first();

            $student->previous_enrollment =
                null;

            if ($previousPeriod) {

                $student->previous_enrollment =
                    Enrollment::query()
                        ->with('group')
                        ->where(
                            'student_id',
                            $student->id
                        )
                        ->where(
                            'academic_period_id',
                            $previousPeriod->id
                        )
                        ->first();
            }
        }

        $enrolledCount = Enrollment::query()
            ->where(
                'school_id',
                $school->id
            )
            ->where(
                'academic_period_id',
                $period->id
            )
            ->where(
                'status',
                'active'
            )
            ->count();


        $availableStudents = Student::query()
            ->where(
                'school_id',
                $school->id
            )
            ->where(
                function ($studentQuery)
                    use ($period) {

                    $studentQuery
                        ->where(
                            'active',
                            true
                        )
                        ->orWhereHas(
                            'enrollments',
                            function ($enrollmentQuery)
                                use ($period) {

                                $enrollmentQuery
                                    ->where(
                                        'academic_period_id',
                                        $period->id
                                    )
                                    ->whereIn(
                                        'status',
                                        [
                                            'temporary_leave',
                                            'withdrawn',
                                        ]
                                    );
                            }
                        );
                }
            )
            ->count();


        return view(
            'admin.enrollments.index',
            compact(
                'school',
                'period',
                'groups',
                'students',
                'enrolledCount',
                'availableStudents',
                'previousPeriod'
            )
        );
    }

    public function save(
        Request $request,
        AcademicPeriod $period,
        Student $student
    ): RedirectResponse {
        $school = $this->getSchool();

        abort_unless(
            $period->school_id === $school->id &&
            $student->school_id === $school->id,
            404
        );

        $validated = $request->validate([
            'group_id' => [
                'required',
                'integer',
            ],
        ]);

        $group = Group::query()
            ->where(
                'school_id',
                $school->id
            )
            ->where('active', true)
            ->findOrFail(
                $validated['group_id']
            );

        $enrollment =
            Enrollment::query()
                ->where(
                    'student_id',
                    $student->id
                )
                ->where(
                    'academic_period_id',
                    $period->id
                )
                ->first();

        if ($enrollment) {

            $wasInactive =
                $enrollment->status !==
                'active';

            $enrollment->update([
                'school_id' =>
                    $school->id,

                'group_id' =>
                    $group->id,

                'status' =>
                    'active',

                'enrolled_at' =>
                    $wasInactive
                        ? today()
                        : $enrollment->enrolled_at,
            ]);

        } else {

            Enrollment::create([
                'school_id' =>
                    $school->id,

                'student_id' =>
                    $student->id,

                'academic_period_id' =>
                    $period->id,

                'group_id' =>
                    $group->id,

                'status' =>
                    'active',

                'enrolled_at' =>
                    today(),
            ]);
        }

        return back()->with(
            'success',
            'Inscripción actualizada correctamente.'
        );
    }

    public function remove(
        AcademicPeriod $period,
        Student $student
    ): RedirectResponse {
        $school = $this->getSchool();

        abort_unless(
            $period->school_id === $school->id &&
            $student->school_id === $school->id,
            404
        );

        Enrollment::query()
            ->where(
                'student_id',
                $student->id
            )
            ->where(
                'academic_period_id',
                $period->id
            )
            ->delete();

        return back()->with(
            'success',
            'Inscripción retirada correctamente.'
        );
    }

    public function copyPrevious(
        AcademicPeriod $period
    ): RedirectResponse {
        $school = $this->getSchool();

        abort_unless(
            $period->school_id === $school->id,
            404
        );

        $previousPeriod =
            AcademicPeriod::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'id',
                    '!=',
                    $period->id
                )
                ->where(
                    'start_date',
                    '<',
                    $period->start_date
                )
                ->orderByDesc(
                    'start_date'
                )
                ->first();

        if (!$previousPeriod) {
            return back()->with(
                'warning',
                'No existe un periodo anterior para copiar.'
            );
        }

        $previousEnrollments =
            Enrollment::query()
                ->with('student')
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'academic_period_id',
                    $previousPeriod->id
                )
                ->where(
                    'status',
                    'active'
                )
                ->get();

        $created = 0;
        $skipped = 0;

        DB::transaction(
            function () use (
                $period,
                $previousEnrollments,
                &$created,
                &$skipped
            ) {
                foreach (
                    $previousEnrollments
                    as $oldEnrollment
                ) {
                    if (!$oldEnrollment->student ||
                        !$oldEnrollment->student->active) {

                        $skipped++;
                        continue;
                    }

                    $exists =
                        Enrollment::query()
                            ->where(
                                'student_id',
                                $oldEnrollment
                                    ->student_id
                            )
                            ->where(
                                'academic_period_id',
                                $period->id
                            )
                            ->exists();

                    if ($exists) {
                        $skipped++;
                        continue;
                    }

                    Enrollment::create([
                        'school_id' =>
                            $oldEnrollment
                                ->school_id,

                        'student_id' =>
                            $oldEnrollment
                                ->student_id,

                        'academic_period_id' =>
                            $period->id,

                        /*
                         * Conservamos inicialmente
                         * el mismo grupo.
                         * Después puede editarse.
                         */
                        'group_id' =>
                            $oldEnrollment
                                ->group_id,

                        'status' =>
                            'active',

                        'enrolled_at' =>
                            $period->start_date,
                    ]);

                    $created++;
                }
            }
        );

        return back()->with(
            'success',
            "Inscripciones copiadas. " .
            "Nuevas: {$created}. " .
            "Omitidas: {$skipped}."
        );
    }

    public function bulkSave(
        Request $request,
        AcademicPeriod $period
    ): RedirectResponse {
        $school = $this->getSchool();

        abort_unless(
            $period->school_id === $school->id,
            404
        );

        $validated = $request->validate([
            'student_ids' => [
                'required',
                'array',
                'min:1',
            ],

            'student_ids.*' => [
                'required',
                'integer',
            ],

            'group_id' => [
                'required',
                'integer',
            ],
        ]);

        $group = Group::query()
            ->where('school_id', $school->id)
            ->where('active', true)
            ->findOrFail(
                $validated['group_id']
            );

        $students = Student::query()
            ->where('school_id', $school->id)
            ->where('active', true)
            ->whereIn(
                'id',
                $validated['student_ids']
            )
            ->get();

        if ($students->isEmpty()) {
            return back()->with(
                'warning',
                'No se encontraron alumnos válidos para procesar.'
            );
        }

        $created = 0;
        $updated = 0;

        DB::transaction(
            function () use (
                $school,
                $period,
                $group,
                $students,
                &$created,
                &$updated
            ) {

                foreach ($students as $student) {

                    $existingEnrollment =
                        Enrollment::query()
                            ->where(
                                'student_id',
                                $student->id
                            )
                            ->where(
                                'academic_period_id',
                                $period->id
                            )
                            ->first();

                    if ($existingEnrollment) {

                        $wasInactive =
                            $existingEnrollment->status !==
                            'active';

                        $existingEnrollment->update([
                            'school_id' =>
                                $school->id,

                            'group_id' =>
                                $group->id,

                            'status' =>
                                'active',

                            'enrolled_at' =>
                                $wasInactive
                                    ? today()
                                    : $existingEnrollment->enrolled_at,
                        ]);

                        $updated++;

                    } else {

                        Enrollment::create([
                            'school_id' =>
                                $school->id,

                            'student_id' =>
                                $student->id,

                            'academic_period_id' =>
                                $period->id,

                            'group_id' =>
                                $group->id,

                            'status' =>
                                'active',

                            'enrolled_at' =>
                                today(),
                        ]);

                        $created++;
                    }
                }
            }
        );

        return back()->with(
            'success',
            "Asignación masiva terminada. " .
            "Nuevas inscripciones: {$created}. " .
            "Actualizadas: {$updated}."
        );
    }

    private function getSchool(): School
    {
        return School::query()
            ->where('active', true)
            ->orderBy('id')
            ->firstOrFail();
    }

    public function enrollStudent(
        Request $request,
        Student $student
    ): RedirectResponse {
        $school = $this->getSchool();

        abort_unless(
            $student->school_id === $school->id,
            404
        );

        $activePeriod =
            AcademicPeriod::query()
                ->where('school_id', $school->id)
                ->where('active', true)
                ->orderByDesc('start_date')
                ->firstOrFail();

        $validated =
            $request->validate([
                'group_id' => [
                    'required',
                    'integer',
                ],
            ]);

        $group =
            Group::query()
                ->where('school_id', $school->id)
                ->where('active', true)
                ->findOrFail(
                    $validated['group_id']
                );

        $enrollment =
            Enrollment::query()
                ->where(
                    'student_id',
                    $student->id
                )
                ->where(
                    'academic_period_id',
                    $activePeriod->id
                )
                ->first();

        if ($enrollment) {

            $wasInactive =
                $enrollment->status !==
                'active';

            $enrollment->update([
                'school_id' =>
                    $school->id,

                'group_id' =>
                    $group->id,

                'status' =>
                    'active',

                'enrolled_at' =>
                    $wasInactive
                        ? today()
                        : $enrollment->enrolled_at,
            ]);

        } else {

            Enrollment::create([
                'school_id' =>
                    $school->id,

                'student_id' =>
                    $student->id,

                'academic_period_id' =>
                    $activePeriod->id,

                'group_id' =>
                    $group->id,

                'status' =>
                    'active',

                'enrolled_at' =>
                    today(),
            ]);
        }

        $student->update([
            'active' => true,
            'academic_status' =>
                Student::STATUS_ACTIVE,
            'inactive_date' => null,
            'inactive_reason' => null,
        ]);

        return back()->with(
            'success',
            'Alumno inscrito correctamente.'
        );
    }


    public function changeGroup(
        Request $request,
        AcademicPeriod $period,
        Student $student
    ): RedirectResponse {
        $school = $this->getSchool();

        abort_unless(
            $period->school_id === $school->id &&
            $student->school_id === $school->id,
            404
        );

        $validated =
            $request->validate([
                'group_id' => [
                    'required',
                    'integer',
                ],
            ]);

        $group =
            Group::query()
                ->where('school_id', $school->id)
                ->where('active', true)
                ->findOrFail(
                    $validated['group_id']
                );

        $enrollment =
            Enrollment::query()
                ->where(
                    'student_id',
                    $student->id
                )
                ->where(
                    'academic_period_id',
                    $period->id
                )
                ->firstOrFail();

        $enrollment->update([
            'group_id' =>
                $group->id,

            'status' =>
                'active',
        ]);

        return back()->with(
            'success',
            'Grupo actualizado correctamente.'
        );
    }


    public function withdrawStudent(
        Request $request,
        AcademicPeriod $period,
        Student $student
    ): RedirectResponse {
        $school = $this->getSchool();

        abort_unless(
            $period->school_id === $school->id &&
            $student->school_id === $school->id,
            404
        );

        $validated =
            $request->validate([
                'withdrawal_type' => [
                    'required',
                    'in:temporary,definitive',
                ],

                'reason' => [
                    'nullable',
                    'string',
                    'max:255',
                ],
            ]);

        $enrollment =
            Enrollment::query()
                ->where(
                    'student_id',
                    $student->id
                )
                ->where(
                    'academic_period_id',
                    $period->id
                )
                ->firstOrFail();

        $enrollment->update([
            'status' =>
                $validated['withdrawal_type']
                === 'temporary'
                    ? 'temporary_leave'
                    : 'withdrawn',
        ]);

        if (
            $validated['withdrawal_type']
            === 'temporary'
        ) {
            $student->update([
                'academic_status' =>
                    Student::STATUS_TEMPORARY_LEAVE,

                'inactive_date' =>
                    today(),

                'inactive_reason' =>
                    $validated['reason']
                    ?: 'Baja temporal.',
            ]);
        } else {
            $student->update([
                'academic_status' =>
                    Student::STATUS_WITHDRAWN,

                'inactive_date' =>
                    today(),

                'inactive_reason' =>
                    $validated['reason']
                    ?: 'Baja definitiva.',
            ]);
        }

        return back()->with(
            'success',
            $validated['withdrawal_type']
            === 'temporary'
                ? 'Baja temporal registrada correctamente.'
                : 'Baja definitiva registrada correctamente.'
        );
    }
}