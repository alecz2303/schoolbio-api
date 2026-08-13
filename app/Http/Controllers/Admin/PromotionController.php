<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use App\Models\PromotionRun;
use App\Models\PromotionGroupResult;
use App\Models\PromotionStudentResult;

class PromotionController extends Controller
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
                ->orderByDesc('start_date')
                ->first();

        if (!$previousPeriod) {
            abort(
                404,
                'No existe un periodo anterior disponible.'
            );
        }


        /*
        * Grupos del periodo origen.
        */
        $sourceGroups =
            Group::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->whereHas(
                    'enrollments',
                    function ($query) use (
                        $previousPeriod
                    ) {
                        $query
                            ->where(
                                'academic_period_id',
                                $previousPeriod->id
                            )
                            ->where(
                                'status',
                                'active'
                            );
                    }
                )
                ->with([
                    'enrollments' =>
                        function ($query)
                            use ($previousPeriod) {

                            $query
                                ->where(
                                    'academic_period_id',
                                    $previousPeriod->id
                                )
                                ->where(
                                    'status',
                                    'active'
                                )
                                ->with('student');
                        },
                ])
                ->withCount([
                    'enrollments as promotion_students_count' =>
                        function ($query)
                            use ($previousPeriod) {

                            $query
                                ->where(
                                    'academic_period_id',
                                    $previousPeriod->id
                                )
                                ->where(
                                    'status',
                                    'active'
                                );
                        },
                ])
                ->orderBy('name')
                ->get();


        /*
        * Grupos disponibles como destino.
        */
        $destinationGroups =
            Group::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'active',
                    true
                )
                ->orderBy('name')
                ->get();


        /*
        * Inscripciones que ya existen
        * en el periodo destino.
        */
        $alreadyEnrolled =
            Enrollment::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'academic_period_id',
                    $period->id
                )
                ->count();


        /*
        * Todas las ejecuciones realizadas
        * entre estos mismos dos periodos.
        */
        $promotionRuns =
            PromotionRun::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'source_period_id',
                    $previousPeriod->id
                )
                ->where(
                    'destination_period_id',
                    $period->id
                )
                ->orderByDesc('executed_at')
                ->orderByDesc('id')
                ->get();


        $promotionRunIds =
            $promotionRuns->pluck('id');


        /*
        * Historial individual.
        *
        * Puede existir más de un resultado
        * para el mismo alumno si hubo varias
        * ejecuciones. Nos quedaremos después
        * con el resultado más reciente.
        */
        $studentHistory =
            PromotionStudentResult::query()
                ->whereIn(
                    'promotion_run_id',
                    $promotionRunIds
                )
                ->orderByDesc('processed_at')
                ->orderByDesc('id')
                ->get();


        /*
        * Resultado histórico más reciente
        * de cada alumno.
        */
        $latestStudentResults =
            $studentHistory
                ->unique('student_id')
                ->keyBy('student_id');


        /*
        * Resumen histórico por grupo.
        */
        $promotionHistory = [];

        foreach ($sourceGroups as $group) {

            $total =
                $group->enrollments
                    ->filter(
                        fn ($enrollment) =>
                            $enrollment->student
                    )
                    ->count();

            $resolved = 0;
            $pending = 0;

            $promoted = 0;
            $kept = 0;
            $graduated = 0;
            $temporaryLeave = 0;
            $withdrawn = 0;
            $skipped = 0;

            foreach (
                $group->enrollments
                as $enrollment
            ) {

                $student =
                    $enrollment->student;

                if (!$student) {
                    continue;
                }

                $result =
                    $latestStudentResults
                        ->get($student->id);

                /*
                * Nunca ha sido procesado.
                */
                if (!$result) {
                    $pending++;

                    continue;
                }

                /*
                * Pending sigue significando
                * que falta una decisión.
                */
                if (
                    $result->resolution ===
                    PromotionStudentResult::
                        RESOLUTION_PENDING
                ) {
                    $pending++;

                    continue;
                }

                /*
                * Cualquier otra resolución
                * representa una decisión.
                */
                $resolved++;

                switch ($result->resolution) {

                    case PromotionStudentResult::
                        RESOLUTION_PROMOTED:

                        $promoted++;

                        break;


                    case PromotionStudentResult::
                        RESOLUTION_KEPT:

                        $kept++;

                        break;


                    case PromotionStudentResult::
                        RESOLUTION_GRADUATED:

                        $graduated++;

                        break;


                    case PromotionStudentResult::
                        RESOLUTION_TEMPORARY_LEAVE:

                        $temporaryLeave++;

                        break;


                    case PromotionStudentResult::
                        RESOLUTION_WITHDRAWN:

                        $withdrawn++;

                        break;


                    case PromotionStudentResult::
                        RESOLUTION_SKIPPED:

                        $skipped++;

                        break;
                }
            }


            /*
            * Estado acumulado del grupo.
            */
            if (
                $total > 0 &&
                $pending === 0
            ) {
                $status =
                    'completed';

            } elseif (
                $resolved > 0
            ) {
                $status =
                    'partial';

            } else {
                $status =
                    'pending';
            }


            $promotionHistory[
                $group->id
            ] = [
                'status' =>
                    $status,

                'total' =>
                    $total,

                'resolved' =>
                    $resolved,

                'pending' =>
                    $pending,

                'promoted' =>
                    $promoted,

                'kept' =>
                    $kept,

                'graduated' =>
                    $graduated,

                'temporary_leave' =>
                    $temporaryLeave,

                'withdrawn' =>
                    $withdrawn,

                'skipped' =>
                    $skipped,
            ];
        }


        /*
        * Resumen general.
        */
        $historyCompletedGroups =
            collect($promotionHistory)
                ->where(
                    'status',
                    'completed'
                )
                ->count();

        $historyPartialGroups =
            collect($promotionHistory)
                ->where(
                    'status',
                    'partial'
                )
                ->count();

        $historyPendingGroups =
            collect($promotionHistory)
                ->where(
                    'status',
                    'pending'
                )
                ->count();


        return view(
            'admin.promotions.index',
            compact(
                'school',
                'period',
                'previousPeriod',
                'sourceGroups',
                'destinationGroups',
                'alreadyEnrolled',
                'promotionRuns',
                'promotionHistory',
                'historyCompletedGroups',
                'historyPartialGroups',
                'historyPendingGroups'
            )
        );
    }

    public function execute(
        Request $request,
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
                ->orderByDesc('start_date')
                ->first();

        if (!$previousPeriod) {
            return back()->with(
                'error',
                'No existe un periodo anterior disponible.'
            );
        }

        $validated = $request->validate([
            'rules' => [
                'required',
                'array',
            ],

            'rules.*.action' => [
                'required',
                'in:promote,keep,graduate,skip',
            ],

            'rules.*.destination_group_id' => [
                'nullable',
                'integer',
            ],

            'exceptions' => [
                'nullable',
                'array',
            ],

            'exceptions.*.action' => [
                'nullable',
                'in:promote,keep,graduate,temporary_leave,withdrawn,skip',
            ],

            'exceptions.*.destination_group_id' => [
                'nullable',
                'integer',
            ],
        ]);

        $rules =
            $validated['rules'];

        $exceptions =
            $validated['exceptions'] ?? [];

        $promoted = 0;
        $kept = 0;
        $graduated = 0;
        $temporaryLeave = 0;
        $withdrawn = 0;
        $skipped = 0;
        $alreadyEnrolled = 0;

        DB::transaction(function () use (
            $school,
            $period,
            $previousPeriod,
            $rules,
            $exceptions,
            &$promoted,
            &$kept,
            &$graduated,
            &$temporaryLeave,
            &$withdrawn,
            &$skipped,
            &$alreadyEnrolled
        ) {

            /*
            * Cada vez que pulsamos Ejecutar promoción
            * queda registrada una ejecución.
            */
            $promotionRun =
                PromotionRun::create([
                    'school_id' =>
                        $school->id,

                    'source_period_id' =>
                        $previousPeriod->id,

                    'destination_period_id' =>
                        $period->id,

                    'status' =>
                        PromotionRun::STATUS_PROCESSING,

                    'total_students' =>
                        0,

                    'resolved_students' =>
                        0,

                    'pending_students' =>
                        0,

                    'executed_at' =>
                        now(),
                ]);

            $runTotal = 0;
            $runResolved = 0;
            $runPending = 0;

            foreach (
                $rules
                as $sourceGroupId => $rule
            ) {

                $sourceGroup =
                    Group::query()
                        ->where(
                            'school_id',
                            $school->id
                        )
                        ->findOrFail(
                            $sourceGroupId
                        );

                $action =
                    $rule['action'];

                $destinationGroup =
                    null;

                /*
                * Regla general:
                * Promover requiere grupo destino.
                */
                if ($action === 'promote') {

                    if (
                        empty(
                            $rule[
                                'destination_group_id'
                            ]
                        )
                    ) {
                        throw new \RuntimeException(
                            'Falta grupo destino para ' .
                            $sourceGroup->name . '.'
                        );
                    }

                    $destinationGroup =
                        Group::query()
                            ->where(
                                'school_id',
                                $school->id
                            )
                            ->where(
                                'active',
                                true
                            )
                            ->findOrFail(
                                $rule[
                                    'destination_group_id'
                                ]
                            );
                }

                /*
                * Alumnos del grupo en el
                * periodo origen.
                */
                $sourceEnrollments =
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
                            'group_id',
                            $sourceGroup->id
                        )
                        ->where(
                            'status',
                            'active'
                        )
                        ->get();

                /*
                * Registro histórico del grupo
                * para esta ejecución.
                */
                $groupResult =
                    PromotionGroupResult::create([
                        'promotion_run_id' =>
                            $promotionRun->id,

                        'source_group_id' =>
                            $sourceGroup->id,

                        'destination_group_id' =>
                            $destinationGroup?->id,

                        'action' =>
                            $action,

                        'status' =>
                            PromotionGroupResult::STATUS_PENDING,

                        'total_students' =>
                            $sourceEnrollments->count(),

                        'resolved_students' =>
                            0,

                        'pending_students' =>
                            $sourceEnrollments->count(),
                    ]);

                $groupResolved = 0;
                $groupPending = 0;

                foreach (
                    $sourceEnrollments
                    as $sourceEnrollment
                ) {

                    $runTotal++;

                    $student =
                        $sourceEnrollment->student;

                    /*
                    * Caso excepcional:
                    * inscripción sin alumno válido.
                    */
                    if (!$student) {
                        $groupPending++;
                        $runPending++;

                        continue;
                    }

                    /*
                    * Regla general.
                    */
                    $effectiveAction =
                        $action;

                    $effectiveDestinationGroup =
                        $destinationGroup;

                    $isException =
                        false;

                    /*
                    * Excepción individual.
                    */
                    $studentException =
                        $exceptions[
                            $student->id
                        ] ?? null;

                    if (
                        $studentException &&
                        !empty(
                            $studentException[
                                'action'
                            ]
                        )
                    ) {
                        $isException =
                            true;

                        $effectiveAction =
                            $studentException[
                                'action'
                            ];

                        $effectiveDestinationGroup =
                            null;

                        if (
                            $effectiveAction ===
                            'promote'
                        ) {
                            $exceptionDestinationId =
                                $studentException[
                                    'destination_group_id'
                                ] ?? null;

                            if (
                                !$exceptionDestinationId
                            ) {
                                throw new \RuntimeException(
                                    'Falta grupo destino para la excepción de ' .
                                    $student->full_name . '.'
                                );
                            }

                            $effectiveDestinationGroup =
                                Group::query()
                                    ->where(
                                        'school_id',
                                        $school->id
                                    )
                                    ->where(
                                        'active',
                                        true
                                    )
                                    ->findOrFail(
                                        $exceptionDestinationId
                                    );
                        }
                    }

                    /*
                    * Valores que se guardarán
                    * en el historial individual.
                    */
                    $resolution =
                        PromotionStudentResult::
                            RESOLUTION_PENDING;

                    $resultDestinationGroup =
                        null;

                    $reason =
                        null;

                    $processedAt =
                        null;

                    /*
                    * Si ya está inscrito en destino
                    * no duplicamos la inscripción.
                    */
                    $exists =
                        Enrollment::query()
                            ->where(
                                'student_id',
                                $student->id
                            )
                            ->where(
                                'academic_period_id',
                                $period->id
                            )
                            ->exists();

                    if ($exists) {

                        $alreadyEnrolled++;

                        $resolution =
                            PromotionStudentResult::
                                RESOLUTION_SKIPPED;

                        $reason =
                            'El alumno ya contaba con una inscripción en el periodo destino.';

                        $processedAt =
                            now();

                    } elseif (
                        $effectiveAction ===
                        'skip'
                    ) {

                        $skipped++;

                        $resolution =
                            PromotionStudentResult::
                                RESOLUTION_SKIPPED;

                        $reason =
                            'Marcado explícitamente como No procesar.';

                        $processedAt =
                            now();

                    } elseif (
                        $effectiveAction ===
                        'graduate'
                    ) {

                        $student->update([
                            'academic_status' =>
                                Student::
                                    STATUS_GRADUATED,

                            'graduation_date' =>
                                $previousPeriod
                                    ->end_date,

                            'inactive_reason' =>
                                null,
                        ]);

                        $graduated++;

                        $resolution =
                            PromotionStudentResult::
                                RESOLUTION_GRADUATED;

                        $reason =
                            'Egreso académico al finalizar el periodo.';

                        $processedAt =
                            now();

                    } elseif (
                        $effectiveAction ===
                        'temporary_leave'
                    ) {

                        $student->update([
                            'academic_status' =>
                                Student::
                                    STATUS_TEMPORARY_LEAVE,

                            'inactive_date' =>
                                today(),

                            'inactive_reason' =>
                                'Baja temporal registrada durante el proceso de promoción.',
                        ]);

                        $temporaryLeave++;

                        $resolution =
                            PromotionStudentResult::
                                RESOLUTION_TEMPORARY_LEAVE;

                        $reason =
                            'Baja temporal registrada durante la promoción.';

                        $processedAt =
                            now();

                    } elseif (
                        $effectiveAction ===
                        'withdrawn'
                    ) {

                        $student->update([
                            'academic_status' =>
                                Student::
                                    STATUS_WITHDRAWN,

                            'inactive_date' =>
                                today(),

                            'inactive_reason' =>
                                'Baja definitiva registrada durante el proceso de promoción.',
                        ]);

                        $withdrawn++;

                        $resolution =
                            PromotionStudentResult::
                                RESOLUTION_WITHDRAWN;

                        $reason =
                            'Baja definitiva registrada durante la promoción.';

                        $processedAt =
                            now();

                    } elseif (
                        $effectiveAction ===
                        'keep'
                    ) {

                        Enrollment::create([
                            'school_id' =>
                                $school->id,

                            'student_id' =>
                                $student->id,

                            'academic_period_id' =>
                                $period->id,

                            'group_id' =>
                                $sourceGroup->id,

                            'status' =>
                                'active',

                            'enrolled_at' =>
                                $period->start_date,
                        ]);

                        if (
                            $student->academic_status !==
                            Student::STATUS_ACTIVE
                        ) {
                            $student->update([
                                'academic_status' =>
                                    Student::
                                        STATUS_ACTIVE,
                            ]);
                        }

                        $kept++;

                        $resolution =
                            PromotionStudentResult::
                                RESOLUTION_KEPT;

                        $resultDestinationGroup =
                            $sourceGroup;

                        $processedAt =
                            now();

                    } elseif (
                        $effectiveAction ===
                        'promote'
                    ) {

                        Enrollment::create([
                            'school_id' =>
                                $school->id,

                            'student_id' =>
                                $student->id,

                            'academic_period_id' =>
                                $period->id,

                            'group_id' =>
                                $effectiveDestinationGroup
                                    ->id,

                            'status' =>
                                'active',

                            'enrolled_at' =>
                                $period->start_date,
                        ]);

                        if (
                            $student->academic_status !==
                            Student::STATUS_ACTIVE
                        ) {
                            $student->update([
                                'academic_status' =>
                                    Student::
                                        STATUS_ACTIVE,
                            ]);
                        }

                        $promoted++;

                        $resolution =
                            PromotionStudentResult::
                                RESOLUTION_PROMOTED;

                        $resultDestinationGroup =
                            $effectiveDestinationGroup;

                        $processedAt =
                            now();
                    }

                    /*
                    * Guardamos el resultado
                    * individual del alumno.
                    */
                    PromotionStudentResult::create([
                        'promotion_run_id' =>
                            $promotionRun->id,

                        'promotion_group_result_id' =>
                            $groupResult->id,

                        'student_id' =>
                            $student->id,

                        'source_group_id' =>
                            $sourceGroup->id,

                        'destination_group_id' =>
                            $resultDestinationGroup?->id,

                        'resolution' =>
                            $resolution,

                        'is_exception' =>
                            $isException,

                        'reason' =>
                            $reason,

                        'processed_at' =>
                            $processedAt,
                    ]);

                    /*
                    * Cualquier resolución distinta
                    * de pending significa que existe
                    * una decisión académica.
                    */
                    if (
                        $resolution ===
                        PromotionStudentResult::
                            RESOLUTION_PENDING
                    ) {
                        $groupPending++;
                        $runPending++;
                    } else {
                        $groupResolved++;
                        $runResolved++;
                    }
                }

                /*
                * Estado final del grupo
                * en ESTA ejecución.
                */
                if (
                    $groupPending === 0
                ) {
                    $groupStatus =
                        PromotionGroupResult::
                            STATUS_COMPLETED;

                } elseif (
                    $groupResolved > 0
                ) {
                    $groupStatus =
                        PromotionGroupResult::
                            STATUS_PARTIAL;

                } else {
                    $groupStatus =
                        PromotionGroupResult::
                            STATUS_PENDING;
                }

                $groupResult->update([
                    'status' =>
                        $groupStatus,

                    'resolved_students' =>
                        $groupResolved,

                    'pending_students' =>
                        $groupPending,
                ]);
            }

            /*
            * Estado final de toda
            * esta ejecución.
            */
            if ($runPending === 0) {
                $runStatus =
                    PromotionRun::
                        STATUS_COMPLETED;

            } elseif (
                $runResolved > 0
            ) {
                $runStatus =
                    PromotionRun::
                        STATUS_PARTIAL;

            } else {
                $runStatus =
                    PromotionRun::
                        STATUS_PROCESSING;
            }

            $promotionRun->update([
                'status' =>
                    $runStatus,

                'total_students' =>
                    $runTotal,

                'resolved_students' =>
                    $runResolved,

                'pending_students' =>
                    $runPending,

                'executed_at' =>
                    now(),
            ]);
        });

        return redirect()
            ->route(
                'admin.enrollments.index',
                $period
            )
            ->with(
                'success',
                "Promoción terminada. " .
                "Promovidos: {$promoted}. " .
                "Mantenidos: {$kept}. " .
                "Egresados: {$graduated}. " .
                "Baja temporal: {$temporaryLeave}. " .
                "Baja definitiva: {$withdrawn}. " .
                "No procesados: {$skipped}. " .
                "Ya inscritos: {$alreadyEnrolled}."
            );
    }

    private function getSchool(): School
    {
        return School::query()
            ->where('active', true)
            ->orderBy('id')
            ->firstOrFail();
    }
}