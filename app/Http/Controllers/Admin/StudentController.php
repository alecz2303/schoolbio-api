<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\AbsenceJustification;
use App\Models\Attendance;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\School;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use App\Services\AttendanceSummaryService;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $school = $this->getSchool();

        $activePeriod = $this->getActivePeriod(
            $school->id
        );

        $groups = Group::query()
            ->where('school_id', $school->id)
            ->where('active', true)
            ->orderBy('name')
            ->get();

        $query = Student::query()
            ->where('school_id', $school->id)
            ->withCount('attendances');

        if ($activePeriod) {
            $query->with([
                'enrollments' => function ($enrollmentQuery)
                    use ($activePeriod) {

                    $enrollmentQuery
                        ->where(
                            'academic_period_id',
                            $activePeriod->id
                        )
                        ->with('group');
                },
            ]);
        } else {
            $query->with('enrollments.group');
        }

        if ($request->filled('search')) {
            $search = trim($request->search);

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
                        )

                        ->orWhere(
                            'first_name',
                            'like',
                            "%{$search}%"
                        )

                        ->orWhere(
                            'paternal_last_name',
                            'like',
                            "%{$search}%"
                        )

                        ->orWhere(
                            'maternal_last_name',
                            'like',
                            "%{$search}%"
                        )

                        ->orWhere(
                            'curp',
                            'like',
                            "%{$search}%"
                        )

                        ->orWhere(
                            'phone',
                            'like',
                            "%{$search}%"
                        )

                        ->orWhere(
                            'email',
                            'like',
                            "%{$search}%"
                        )

                        ->orWhere(
                            'father_name',
                            'like',
                            "%{$search}%"
                        )

                        ->orWhere(
                            'father_phone',
                            'like',
                            "%{$search}%"
                        )

                        ->orWhere(
                            'mother_name',
                            'like',
                            "%{$search}%"
                        )

                        ->orWhere(
                            'mother_phone',
                            'like',
                            "%{$search}%"
                        )

                        ->orWhere(
                            'guardian_name',
                            'like',
                            "%{$search}%"
                        )

                        ->orWhere(
                            'guardian_phone',
                            'like',
                            "%{$search}%"
                        );
                }
            );
        }

        if ($request->filled('status')) {
            $allowedStatuses = [
                Student::STATUS_ACTIVE,
                Student::STATUS_TEMPORARY_LEAVE,
                Student::STATUS_WITHDRAWN,
                Student::STATUS_GRADUATED,
            ];

            if (in_array(
                $request->status,
                $allowedStatuses,
                true
            )) {
                $query->where(
                    'academic_status',
                    $request->status
                );
            }
        }

        if ($request->filled('group_id') &&
            $activePeriod) {

            $groupId =
                $request->integer('group_id');

            $query->whereHas(
                'enrollments',
                function ($enrollmentQuery)
                    use ($activePeriod, $groupId) {

                    $enrollmentQuery
                        ->where(
                            'academic_period_id',
                            $activePeriod->id
                        )
                        ->where(
                            'group_id',
                            $groupId
                        );
                }
            );
        }

        if ($request->filled('enrollment_status') &&
            $activePeriod) {

            if ($request->enrollment_status ===
                'enrolled') {

                $query->whereHas(
                    'enrollments',
                    function ($enrollmentQuery)
                        use ($activePeriod) {

                        $enrollmentQuery
                            ->where(
                                'academic_period_id',
                                $activePeriod->id
                            )
                            ->where(
                                'status',
                                'active'
                            );
                    }
                );
            }

            if ($request->enrollment_status ===
                'not_enrolled') {

                $query->whereDoesntHave(
                    'enrollments',
                    function ($enrollmentQuery)
                        use ($activePeriod) {

                        $enrollmentQuery
                            ->where(
                                'academic_period_id',
                                $activePeriod->id
                            )
                            ->where(
                                'status',
                                'active'
                            );
                    }
                );
            }
        }

        $students = $query
            ->orderBy('full_name')
            ->paginate(20)
            ->withQueryString();

        foreach ($students as $student) {
            $currentEnrollment =
                $student->enrollments
                    ->firstWhere(
                        'status',
                        'active'
                    );

            $periodRecord =
                $student->enrollments->first();

            $displayEnrollment =
                $currentEnrollment ??
                $periodRecord;

            $student->admin_group_name =
                $displayEnrollment?->group?->name;

            $student->admin_grade_name =
                $displayEnrollment?->group?->grade_name;

            $student->admin_shift_name =
                $displayEnrollment?->group?->shift_name;

            $student->admin_program_name =
                $displayEnrollment?->group?->program_name;

            $student->admin_enrollment_status =
                $currentEnrollment?->status;
        }


        /*
         * =========================================================
         * RESPUESTA DINÁMICA
         * =========================================================
         *
         * Las búsquedas y filtros AJAX solo necesitan volver a
         * renderizar el bloque de resultados. Evitamos recalcular
         * los indicadores globales del encabezado en cada tecla.
         */
        if ($request->ajax()) {
            return view(
                'admin.students._results',
                compact(
                    'students'
                )
            );
        }


        $totalStudents = Student::query()
            ->where('school_id', $school->id)
            ->count();

        $activeStudents = Student::query()
            ->where('school_id', $school->id)
            ->where(
                'academic_status',
                Student::STATUS_ACTIVE
            )
            ->count();

        $enrolledStudents = 0;

        if ($activePeriod) {
            $enrolledStudents = Enrollment::query()
                ->where('school_id', $school->id)
                ->where(
                    'academic_period_id',
                    $activePeriod->id
                )
                ->where('status', 'active')
                ->count();
        }

        return view(
            'admin.students.index',
            compact(
                'school',
                'activePeriod',
                'groups',
                'students',
                'totalStudents',
                'activeStudents',
                'enrolledStudents'
            )
        );
    }

    public function create(): View
    {
        $school = $this->getSchool();

        $activePeriod = $this->getActivePeriod(
            $school->id
        );

        $groups = Group::query()
            ->where('school_id', $school->id)
            ->where('active', true)
            ->orderBy('name')
            ->get();

        return view(
            'admin.students.create',
            compact(
                'school',
                'activePeriod',
                'groups'
            )
        );
    }

    public function store(
        Request $request
    ): RedirectResponse {
        $school = $this->getSchool();

        $activePeriod = $this->getActivePeriod(
            $school->id
        );

        $validated = $request->validate([
            'enrollment' => ['required', 'string', 'max:50'],

            'full_name' => [
                'nullable',
                'string',
                'max:180',
                'required_without:first_name',
            ],

            'first_name' => [
                'nullable',
                'string',
                'max:100',
                'required_without:full_name',
            ],

            'father_name' => [
                'nullable',
                'string',
                'max:180',
            ],

            'father_phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'father_email' => [
                'nullable',
                'email',
                'max:150',
            ],

            'mother_name' => [
                'nullable',
                'string',
                'max:180',
            ],

            'mother_phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'mother_email' => [
                'nullable',
                'email',
                'max:150',
            ],

            'paternal_last_name' => ['nullable', 'string', 'max:100'],
            'maternal_last_name' => ['nullable', 'string', 'max:100'],
            'curp' => ['nullable', 'string', 'size:18'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'sex' => ['nullable', 'string', 'max:20'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],

            'address_street' => ['nullable', 'string', 'max:150'],
            'address_number' => ['nullable', 'string', 'max:30'],
            'address_neighborhood' => ['nullable', 'string', 'max:120'],
            'address_city' => ['nullable', 'string', 'max:120'],
            'address_state' => ['nullable', 'string', 'max:120'],
            'postal_code' => ['nullable', 'string', 'max:10'],

            'guardian_name' => ['nullable', 'string', 'max:180'],
            'guardian_relationship' => ['nullable', 'string', 'max:80'],
            'guardian_phone' => ['nullable', 'string', 'max:30'],
            'guardian_email' => ['nullable', 'email', 'max:150'],

            'group_id' => ['nullable', 'integer'],
            'active' => ['nullable', 'boolean'],
        ]);

        $exists = Student::query()
            ->where('school_id', $school->id)
            ->where(
                'enrollment',
                $this->normalizeEnrollment($validated['enrollment'])
            )
            ->exists();

        if ($exists) {
            return back()
                ->withErrors([
                    'enrollment' =>
                        'La matrícula ya está registrada.',
                ])
                ->withInput();
        }


        if (!empty($validated['curp'])) {
            $curpExists = Student::query()
                ->where('school_id', $school->id)
                ->where(
                    'curp',
                    strtoupper(trim($validated['curp']))
                )
                ->exists();

            if ($curpExists) {
                return back()
                    ->withErrors([
                        'curp' =>
                            'La CURP ya pertenece a otro alumno.',
                    ])
                    ->withInput();
            }
        }

        DB::transaction(function () use (
            $school,
            $activePeriod,
            $validated
        ) {
            $studentData =
                $this->studentProfileData($validated);

            $studentData['school_id'] =
                $school->id;

            $studentData['enrollment'] =
                $this->normalizeEnrollment($validated['enrollment']);

            $studentData['academic_status'] =
                (
                    (bool) (
                        $validated['active'] ??
                        true
                    )
                )
                    ? Student::STATUS_ACTIVE
                    : Student::STATUS_WITHDRAWN;

            $student =
                Student::create($studentData);

            if ($activePeriod &&
                !empty($validated['group_id'])) {

                $group = Group::query()
                    ->where('school_id', $school->id)
                    ->findOrFail(
                        $validated['group_id']
                    );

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
        });

        return redirect()
            ->route('admin.students.index')
            ->with(
                'success',
                'Alumno registrado correctamente.'
            );
    }

    public function edit(
        Student $student
    ): View {
        $school = $this->getSchool();

        abort_unless(
            $student->school_id === $school->id,
            404
        );

        $activePeriod = $this->getActivePeriod(
            $school->id
        );

        $groups = Group::query()
            ->where('school_id', $school->id)
            ->where('active', true)
            ->orderBy('name')
            ->get();

        $currentEnrollment = null;

        if ($activePeriod) {
            $currentEnrollment =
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
        }

        return view(
            'admin.students.edit',
            compact(
                'school',
                'student',
                'activePeriod',
                'groups',
                'currentEnrollment'
            )
        );
    }

    public function show(
        Student $student,
        AttendanceSummaryService $attendanceSummaryService
    ): View {
        $school = $this->getSchool();


        abort_unless(
            $student->school_id === $school->id,
            404
        );


        $activePeriod =
            $this->getActivePeriod(
                $school->id
            );


        /*
         * =========================================================
         * HISTORIAL ACADÉMICO
         * =========================================================
         */

        $student->load([
            'enrollments' => function ($query) {
                $query
                    ->with([
                        'academicPeriod',
                        'group',
                    ])
                    ->orderByDesc(
                        'academic_period_id'
                    );
            },
        ]);


        $currentEnrollment =
            $activePeriod
                ? $student
                    ->enrollments
                    ->first(
                        function ($enrollment)
                            use ($activePeriod) {

                            return
                                $enrollment
                                    ->academic_period_id
                                ===
                                $activePeriod->id;
                        }
                    )
                : null;


        /*
         * =========================================================
         * RESUMEN DE ASISTENCIA
         * =========================================================
         */

        $attendanceSummary =
            $activePeriod
                ? $attendanceSummaryService
                    ->summarize(
                        $student,
                        $activePeriod
                    )
                : null;


        /*
         * =========================================================
         * MARCAJES BIOMÉTRICOS
         * =========================================================
         *
         * Conservamos todos los marcajes, pero para el expediente
         * agrupamos por día y tomamos únicamente el primero.
         */

        $attendanceRecords =
            Attendance::query()
                ->with([
                    'academicPeriod',
                    'device',
                ])
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'student_id',
                    $student->id
                )
                ->orderBy(
                    'registered_at'
                )
                ->get();


        $attendanceDays =
            $attendanceRecords
                ->groupBy(
                    function (
                        Attendance $attendance
                    ) {
                        return
                            $attendance
                                ->registered_at
                                ->format(
                                    'Y-m-d'
                                );
                    }
                )
                ->map(
                    function ($dayRecords) {
                        return
                            $dayRecords
                                ->first();
                    }
                )
                ->sortByDesc(
                    'registered_at'
                )
                ->values();


        $totalAttendanceDays =
            $attendanceDays
                ->count();


        $activePeriodAttendanceDays =
            $activePeriod
                ? $attendanceDays
                    ->where(
                        'academic_period_id',
                        $activePeriod->id
                    )
                    ->count()
                : 0;


        $lastAttendance =
            $attendanceDays
                ->first();


        /*
         * =========================================================
         * JUSTIFICACIONES
         * =========================================================
         */

        $justifications =
            AbsenceJustification::query()
                ->with(
                    'academicPeriod'
                )
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'student_id',
                    $student->id
                )
                ->orderByDesc(
                    'absence_date'
                )
                ->get();


        $totalJustifications =
            $justifications
                ->count();


        $activePeriodJustifications =
            $activePeriod
                ? $justifications
                    ->where(
                        'academic_period_id',
                        $activePeriod->id
                    )
                    ->count()
                : 0;


        /*
         * =========================================================
         * CONTACTOS FAMILIARES
         * =========================================================
         */

        $familyContacts = collect();


        if (
            $student->father_name ||
            $student->father_phone ||
            $student->father_email
        ) {
            $familyContacts->push([
                'type' =>
                    'father',

                'label' =>
                    'Padre',

                'name' =>
                    $student->father_name,

                'relationship' =>
                    'Padre',

                'phone' =>
                    $student->father_phone,

                'email' =>
                    $student->father_email,
            ]);
        }


        if (
            $student->mother_name ||
            $student->mother_phone ||
            $student->mother_email
        ) {
            $familyContacts->push([
                'type' =>
                    'mother',

                'label' =>
                    'Madre',

                'name' =>
                    $student->mother_name,

                'relationship' =>
                    'Madre',

                'phone' =>
                    $student->mother_phone,

                'email' =>
                    $student->mother_email,
            ]);
        }


        if (
            $student->guardian_name ||
            $student->guardian_phone ||
            $student->guardian_email ||
            $student->guardian_relationship
        ) {
            $familyContacts->push([
                'type' =>
                    'guardian',

                'label' =>
                    'Tutor / responsable',

                'name' =>
                    $student->guardian_name,

                'relationship' =>
                    $student
                        ->guardian_relationship,

                'phone' =>
                    $student->guardian_phone,

                'email' =>
                    $student->guardian_email,
            ]);
        }


        return view(
            'admin.students.show',
            compact(
                'school',
                'student',
                'activePeriod',
                'currentEnrollment',
                'attendanceSummary',
                'attendanceDays',
                'totalAttendanceDays',
                'activePeriodAttendanceDays',
                'lastAttendance',
                'justifications',
                'totalJustifications',
                'activePeriodJustifications',
                'familyContacts'
            )
        );
    }


    public function update(
        Request $request,
        Student $student
    ): RedirectResponse {
        $school = $this->getSchool();

        abort_unless(
            $student->school_id === $school->id,
            404
        );

        $activePeriod = $this->getActivePeriod(
            $school->id
        );

        $validated = $request->validate([
            'enrollment' => ['required', 'string', 'max:50'],

            'full_name' => [
                'nullable',
                'string',
                'max:180',
                'required_without:first_name',
            ],

            'first_name' => [
                'nullable',
                'string',
                'max:100',
                'required_without:full_name',
            ],

            'father_name' => [
                'nullable',
                'string',
                'max:180',
            ],

            'father_phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'father_email' => [
                'nullable',
                'email',
                'max:150',
            ],

            'mother_name' => [
                'nullable',
                'string',
                'max:180',
            ],

            'mother_phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'mother_email' => [
                'nullable',
                'email',
                'max:150',
            ],

            'paternal_last_name' => ['nullable', 'string', 'max:100'],
            'maternal_last_name' => ['nullable', 'string', 'max:100'],
            'curp' => ['nullable', 'string', 'size:18'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'sex' => ['nullable', 'string', 'max:20'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],

            'address_street' => ['nullable', 'string', 'max:150'],
            'address_number' => ['nullable', 'string', 'max:30'],
            'address_neighborhood' => ['nullable', 'string', 'max:120'],
            'address_city' => ['nullable', 'string', 'max:120'],
            'address_state' => ['nullable', 'string', 'max:120'],
            'postal_code' => ['nullable', 'string', 'max:10'],

            'guardian_name' => ['nullable', 'string', 'max:180'],
            'guardian_relationship' => ['nullable', 'string', 'max:80'],
            'guardian_phone' => ['nullable', 'string', 'max:30'],
            'guardian_email' => ['nullable', 'email', 'max:150'],

            'group_id' => ['nullable', 'integer'],
            'active' => ['nullable', 'boolean'],
        ]);

        $duplicate = Student::query()
            ->where('school_id', $school->id)
            ->where(
                'enrollment',
                $this->normalizeEnrollment($validated['enrollment'])
            )
            ->where('id', '!=', $student->id)
            ->exists();

        if ($duplicate) {
            return back()
                ->withErrors([
                    'enrollment' =>
                        'La matrícula pertenece a otro alumno.',
                ])
                ->withInput();
        }


        if (!empty($validated['curp'])) {
            $curpDuplicate = Student::query()
                ->where('school_id', $school->id)
                ->where('id', '!=', $student->id)
                ->where(
                    'curp',
                    strtoupper(trim($validated['curp']))
                )
                ->exists();

            if ($curpDuplicate) {
                return back()
                    ->withErrors([
                        'curp' =>
                            'La CURP pertenece a otro alumno.',
                    ])
                    ->withInput();
            }
        }

        DB::transaction(function () use (
            $school,
            $student,
            $activePeriod,
            $validated
        ) {
            $studentData =
                $this->studentProfileData($validated);

            $studentData['enrollment'] =
                $this->normalizeEnrollment($validated['enrollment']);

            $studentData['academic_status'] =
                (
                    (bool) (
                        $validated['active'] ??
                        false
                    )
                )
                    ? Student::STATUS_ACTIVE
                    : Student::STATUS_WITHDRAWN;

            $student->update($studentData);

            if (!$activePeriod) {
                return;
            }

            if (!empty($validated['group_id'])) {
                $group = Group::query()
                    ->where('school_id', $school->id)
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
            } else {
                /*
                 * Conservamos la inscripción histórica.
                 * Si estaba activa, pasa a withdrawn.
                 */
                $enrollment = Enrollment::query()
                    ->where(
                        'student_id',
                        $student->id
                    )
                    ->where(
                        'academic_period_id',
                        $activePeriod->id
                    )
                    ->first();

                if (
                    $enrollment &&
                    $enrollment->status === 'active'
                ) {
                    $enrollment->update([
                        'status' => 'withdrawn',
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.students.index')
            ->with(
                'success',
                'Alumno actualizado correctamente.'
            );
    }

    public function importForm(): View
    {
        $school = $this->getSchool();

        $activePeriod = $this->getActivePeriod(
            $school->id
        );

        return view(
            'admin.students.import',
            compact(
                'school',
                'activePeriod'
            )
        );
    }

    public function importCsv(
        Request $request
    ): RedirectResponse {
        $school =
            $this->getSchool();

        $activePeriod =
            $this->getActivePeriod(
                $school->id
            );


        if (!$activePeriod) {
            return back()
                ->withErrors([
                    'csv_file' =>
                        'Debe existir un periodo académico activo.',
                ]);
        }


        $request->validate([
            'csv_file' => [
                'required',
                'file',
                'mimes:csv,txt',
                'max:5120',
            ],
        ]);


        $path =
            $request
                ->file(
                    'csv_file'
                )
                ->getRealPath();


        $handle =
            fopen(
                $path,
                'r'
            );


        if (!$handle) {
            return back()
                ->withErrors([
                    'csv_file' =>
                        'No fue posible leer el archivo.',
                ]);
        }


        $firstLine =
            fgets(
                $handle
            );


        if ($firstLine === false) {
            fclose(
                $handle
            );


            return back()
                ->withErrors([
                    'csv_file' =>
                        'El archivo está vacío.',
                ]);
        }


        /*
         * =========================================================
         * DELIMITADOR
         * =========================================================
         *
         * Excel en español suele generar CSV separado por punto
         * y coma. También aceptamos coma.
         */
        $delimiter =
            substr_count(
                $firstLine,
                ';'
            )
            >
            substr_count(
                $firstLine,
                ','
            )
                ? ';'
                : ',';


        rewind(
            $handle
        );


        $headers =
            fgetcsv(
                $handle,
                0,
                $delimiter
            );


        if (!$headers) {
            fclose(
                $handle
            );


            return back()
                ->withErrors([
                    'csv_file' =>
                        'No fue posible leer los encabezados.',
                ]);
        }


        $headers =
            array_map(
                fn ($header) =>
                    $this->normalizeHeader(
                        (string) $header
                    ),
                $headers
            );


        /*
         * =========================================================
         * ENCABEZADOS MÍNIMOS
         * =========================================================
         *
         * Matrícula siempre es obligatoria.
         *
         * El nombre puede venir como:
         *
         * - full_name / nombre_completo
         * - first_name + apellidos
         */
        if (
            !in_array(
                'matricula',
                $headers,
                true
            )
        ) {
            fclose(
                $handle
            );


            return back()
                ->withErrors([
                    'csv_file' =>
                        'Falta la columna matrícula.',
                ]);
        }


        $hasFullName =
            in_array(
                'full_name',
                $headers,
                true
            );


        $hasFirstName =
            in_array(
                'first_name',
                $headers,
                true
            );


        if (
            !$hasFullName &&
            !$hasFirstName
        ) {
            fclose(
                $handle
            );


            return back()
                ->withErrors([
                    'csv_file' =>
                        'El archivo debe incluir nombre_completo ' .
                        'o first_name/nombres.',
                ]);
        }


        /*
         * =========================================================
         * CONTADORES
         * =========================================================
         */

        $created =
            0;


        $updated =
            0;


        $enrollments =
            0;


        $groupsCreated =
            0;


        $errors =
            [];


        $lineNumber =
            1;


        while (
            (
                $row =
                    fgetcsv(
                        $handle,
                        0,
                        $delimiter
                    )
            ) !== false
        ) {
            $lineNumber++;


            /*
             * Línea completamente vacía.
             */
            if (
                count(
                    $row
                ) === 1 &&
                trim(
                    (string) (
                        $row[0] ??
                        ''
                    )
                ) === ''
            ) {
                continue;
            }


            try {
                $data =
                    [];


                foreach (
                    $headers
                    as $index =>
                        $header
                ) {
                    if (
                        $header === ''
                    ) {
                        continue;
                    }


                    $data[
                        $header
                    ] =
                        trim(
                            (string) (
                                $row[
                                    $index
                                ] ??
                                ''
                            )
                        );
                }


                $enrollment =
                    $this->normalizeEnrollment(
                        $data[
                            'matricula'
                        ] ?? ''
                    );


                if (
                    $enrollment === ''
                ) {
                    throw new \RuntimeException(
                        'La matrícula es obligatoria.'
                    );
                }


                /*
                 * =================================================
                 * DATOS PERSONALES
                 * =================================================
                 */

                $profileData =
                    $this
                        ->csvStudentProfileData(
                            $data
                        );


                $fullName =
                    $profileData[
                        'full_name'
                    ] ?? null;


                if (
                    empty(
                        $fullName
                    )
                ) {
                    $fullName =
                        $this
                            ->buildFullNameFromParts(
                                $profileData
                            );


                    if (
                        $fullName !== ''
                    ) {
                        $profileData[
                            'full_name'
                        ] =
                            $fullName;
                    }
                }


                if (
                    empty(
                        $profileData[
                            'full_name'
                        ]
                    )
                ) {
                    throw new \RuntimeException(
                        'El nombre del alumno es obligatorio.'
                    );
                }


                /*
                 * =================================================
                 * CURP
                 * =================================================
                 */

                if (
                    !empty(
                        $profileData[
                            'curp'
                        ]
                    ) &&
                    strlen(
                        $profileData[
                            'curp'
                        ]
                    ) !== 18
                ) {
                    throw new \RuntimeException(
                        'La CURP debe contener 18 caracteres.'
                    );
                }


                /*
                 * =================================================
                 * GRUPO
                 * =================================================
                 *
                 * El grupo ahora es opcional. Esto permite usar un
                 * CSV únicamente para actualizar datos personales.
                 *
                 * Si viene grupo, se crea/actualiza la inscripción
                 * del periodo activo.
                 */
                $groupName =
                    trim(
                        (string) (
                            $data[
                                'grupo'
                            ] ??
                            ''
                        )
                    );


                DB::transaction(
                    function () use (
                        $school,
                        $activePeriod,
                        $data,
                        $enrollment,
                        $profileData,
                        $groupName,
                        &$created,
                        &$updated,
                        &$enrollments,
                        &$groupsCreated
                    ) {
                        $student =
                            Student::query()
                                ->where(
                                    'school_id',
                                    $school->id
                                )
                                ->where(
                                    'enrollment',
                                    $enrollment
                                )
                                ->first();


                        /*
                         * =========================================
                         * CURP DUPLICADA
                         * =========================================
                         */

                        if (
                            !empty(
                                $profileData[
                                    'curp'
                                ]
                            )
                        ) {
                            $curpDuplicateQuery =
                                Student::query()
                                    ->where(
                                        'school_id',
                                        $school->id
                                    )
                                    ->where(
                                        'curp',
                                        $profileData[
                                            'curp'
                                        ]
                                    );


                            if ($student) {
                                $curpDuplicateQuery
                                    ->where(
                                        'id',
                                        '!=',
                                        $student->id
                                    );
                            }


                            if (
                                $curpDuplicateQuery
                                    ->exists()
                            ) {
                                throw new \RuntimeException(
                                    'La CURP ya pertenece a otro alumno.'
                                );
                            }
                        }


                        $academicStatus =
                            $this
                                ->csvAcademicStatus(
                                    $data
                                );


                        if (!$student) {
                            $student =
                                Student::create(
                                    array_merge(
                                        [
                                            'school_id' =>
                                                $school->id,

                                            'enrollment' =>
                                                $enrollment,

                                            'academic_status' =>
                                                $academicStatus,
                                        ],
                                        $profileData
                                    )
                                );


                            $created++;
                        } else {
                            /*
                             * Solo actualizamos los campos que
                             * realmente vienen en el CSV.
                             *
                             * Así un archivo corto no borra datos
                             * familiares o de domicilio existentes.
                             */
                            $student->update(
                                array_merge(
                                    $profileData,
                                    [
                                        'academic_status' =>
                                            $academicStatus,
                                    ]
                                )
                            );


                            $updated++;
                        }


                        /*
                         * =========================================
                         * GRUPO E INSCRIPCIÓN
                         * =========================================
                         */

                        if (
                            $groupName === ''
                        ) {
                            return;
                        }


                        $group =
                            Group::query()
                                ->where(
                                    'school_id',
                                    $school->id
                                )
                                ->where(
                                    'name',
                                    $groupName
                                )
                                ->first();


                        if (!$group) {
                            $group =
                                Group::create([
                                    'school_id' =>
                                        $school->id,

                                    'name' =>
                                        $groupName,

                                    'grade_name' =>
                                        $this
                                            ->nullableCsvValue(
                                                $data[
                                                    'grado'
                                                ] ?? null
                                            ),

                                    'shift_name' =>
                                        $this
                                            ->nullableCsvValue(
                                                $data[
                                                    'turno'
                                                ] ?? null
                                            ),

                                    'program_name' =>
                                        $this
                                            ->nullableCsvValue(
                                                $data[
                                                    'programa'
                                                ] ?? null
                                            ),

                                    'active' =>
                                        true,
                                ]);


                            $groupsCreated++;
                        } else {
                            $groupUpdates =
                                [
                                    'active' =>
                                        true,
                                ];


                            if (
                                array_key_exists(
                                    'grado',
                                    $data
                                )
                            ) {
                                $groupUpdates[
                                    'grade_name'
                                ] =
                                    $this
                                        ->nullableCsvValue(
                                            $data[
                                                'grado'
                                            ]
                                        );
                            }


                            if (
                                array_key_exists(
                                    'turno',
                                    $data
                                )
                            ) {
                                $groupUpdates[
                                    'shift_name'
                                ] =
                                    $this
                                        ->nullableCsvValue(
                                            $data[
                                                'turno'
                                            ]
                                        );
                            }


                            if (
                                array_key_exists(
                                    'programa',
                                    $data
                                )
                            ) {
                                $groupUpdates[
                                    'program_name'
                                ] =
                                    $this
                                        ->nullableCsvValue(
                                            $data[
                                                'programa'
                                            ]
                                        );
                            }


                            $group->update(
                                $groupUpdates
                            );
                        }


                        $existingEnrollment =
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


                        if ($existingEnrollment) {
                            $wasInactive =
                                $existingEnrollment
                                    ->status
                                !==
                                'active';


                            $existingEnrollment
                                ->update([
                                    'school_id' =>
                                        $school->id,

                                    'group_id' =>
                                        $group->id,

                                    'status' =>
                                        'active',

                                    'enrolled_at' =>
                                        $wasInactive
                                            ? today()
                                            : (
                                                $existingEnrollment
                                                    ->enrolled_at
                                                ??
                                                today()
                                            ),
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


                        $enrollments++;
                    }
                );
            } catch (
                \Throwable $exception
            ) {
                $errors[] =
                    "Fila {$lineNumber}: "
                    .
                    $exception
                        ->getMessage();
            }
        }


        fclose(
            $handle
        );


        return redirect()
            ->route(
                'admin.students.index'
            )
            ->with(
                'success',
                "Importación terminada. " .
                "Nuevos: {$created}. " .
                "Actualizados: {$updated}. " .
                "Inscripciones procesadas: {$enrollments}. " .
                "Grupos creados: {$groupsCreated}. " .
                "Errores: " .
                count(
                    $errors
                ) .
                "."
            )
            ->with(
                'import_errors',
                $errors
            );
    }


    public function history(
        Student $student,
        AttendanceSummaryService $attendanceSummaryService
    ): View {
        $school = $this->getSchool();

        abort_unless(
            $student->school_id === $school->id,
            404
        );

        $activePeriod =
            $this->getActivePeriod(
                $school->id
            );

        $attendanceSummary =
            $activePeriod
                ? $attendanceSummaryService
                    ->summarize(
                        $student,
                        $activePeriod
                    )
                : null;

        $student->load([
            'enrollments' => function ($query) {
                $query
                    ->with([
                        'academicPeriod',
                        'group',
                    ])
                    ->orderByDesc(
                        'academic_period_id'
                    );
            },
        ]);

        $promotionResults =
            \App\Models\PromotionStudentResult::query()
                ->with([
                    'promotionRun.sourcePeriod',
                    'promotionRun.destinationPeriod',
                    'sourceGroup',
                    'destinationGroup',
                ])
                ->where(
                    'student_id',
                    $student->id
                )
                ->orderByDesc(
                    'processed_at'
                )
                ->orderByDesc('id')
                ->get();


        /*
        * Asistencias del alumno.
        */
        $attendances =
            \App\Models\Attendance::query()
                ->with([
                    'academicPeriod',
                    'device',
                ])
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'student_id',
                    $student->id
                )
                ->orderByDesc(
                    'registered_at'
                )
                ->get();


        /*
        * Agregamos el grupo correspondiente
        * a cada asistencia según el periodo.
        */
        foreach ($attendances as $attendance) {

            $attendance->admin_group_name =
                null;

            if (
                !$attendance
                    ->academic_period_id
            ) {
                continue;
            }

            $enrollment =
                $student->enrollments
                    ->first(
                        function ($enrollment)
                            use ($attendance) {

                            return
                                $enrollment
                                    ->academic_period_id
                                ===
                                $attendance
                                    ->academic_period_id;
                        }
                    );

            $attendance->admin_group_name =
                $enrollment?->group?->name;
        }


        $totalAttendances =
            $attendances->count();


        $activePeriodAttendances =
            $activePeriod
                ? $attendances
                    ->where(
                        'academic_period_id',
                        $activePeriod->id
                    )
                    ->count()
                : 0;


        $lastAttendance =
            $attendances->first();


        $attendanceDevices =
            $attendances
                ->pluck('device.name')
                ->filter()
                ->unique()
                ->count();


        return view(
            'admin.students.history',
            compact(
                'school',
                'student',
                'activePeriod',
                'promotionResults',
                'attendances',
                'totalAttendances',
                'activePeriodAttendances',
                'lastAttendance',
                'attendanceSummary',
                'attendanceDevices'
            )
        );
    }

    public function toggleStatus(
        Student $student
    ): RedirectResponse {
        $school = $this->getSchool();

        abort_unless(
            $student->school_id === $school->id,
            404
        );

        if (
            $student->academic_status ===
            Student::STATUS_ACTIVE
        ) {
            $student->update([
                'academic_status' =>
                    Student::STATUS_WITHDRAWN,

                'inactive_date' =>
                    today(),

                'inactive_reason' =>
                    'Desactivado manualmente desde SchoolBio.',
            ]);

            $message =
                'Alumno dado de baja correctamente.';
        } else {
            $student->update([
                'academic_status' =>
                    Student::STATUS_ACTIVE,

                'inactive_date' =>
                    null,

                'inactive_reason' =>
                    null,
            ]);

            $message =
                'Alumno activado correctamente.';
        }

        return redirect()
            ->route('admin.students.index')
            ->with(
                'success',
                $message
            );
    }


    private function studentProfileData(
        array $validated
    ): array {
        /*
        * =========================================================
        * CAMPOS DEL PERFIL
        * =========================================================
        *
        * Aquí centralizamos todos los datos personales,
        * familiares y de contacto del alumno.
        *
        * No incluimos:
        *
        * - school_id
        * - enrollment
        * - academic_status
        * - active
        * - group_id
        *
        * porque esos datos se procesan por separado.
        */

        $fields = [

            /*
            * Nombre
            */
            'full_name',

            'first_name',
            'paternal_last_name',
            'maternal_last_name',


            /*
            * Identificación personal
            */
            'curp',
            'birth_date',
            'sex',


            /*
            * Contacto del alumno
            */
            'phone',
            'email',


            /*
            * Domicilio
            */
            'address_street',
            'address_number',
            'address_neighborhood',
            'address_city',
            'address_state',
            'postal_code',


            /*
            * Padre
            */
            'father_name',
            'father_phone',
            'father_email',


            /*
            * Madre
            */
            'mother_name',
            'mother_phone',
            'mother_email',


            /*
            * Tutor / responsable
            */
            'guardian_name',
            'guardian_relationship',
            'guardian_phone',
            'guardian_email',
        ];


        $data = [];


        /*
        * =========================================================
        * LIMPIEZA GENERAL
        * =========================================================
        *
        * - Eliminamos espacios al inicio/final.
        * - Strings vacíos se convierten a NULL.
        */

        foreach (
            $fields
            as $field
        ) {

            if (
                !array_key_exists(
                    $field,
                    $validated
                )
            ) {
                continue;
            }


            $value =
                $validated[$field];


            if (
                is_string(
                    $value
                )
            ) {

                $value =
                    trim(
                        $value
                    );


                if (
                    $value === ''
                ) {
                    $value = null;
                }
            }


            $data[$field] =
                $value;
        }


        /*
        * =========================================================
        * CURP
        * =========================================================
        *
        * Siempre en mayúsculas y sin espacios.
        */

        if (
            !empty(
                $data['curp']
            )
        ) {

            $data['curp'] =
                strtoupper(
                    preg_replace(
                        '/\s+/',
                        '',
                        $data['curp']
                    )
                );
        }


        /*
        * =========================================================
        * CORREOS
        * =========================================================
        *
        * Guardamos todos los correos en minúsculas
        * para evitar diferencias innecesarias.
        */

        $emailFields = [
            'email',
            'father_email',
            'mother_email',
            'guardian_email',
        ];


        foreach (
            $emailFields
            as $emailField
        ) {

            if (
                !empty(
                    $data[$emailField]
                )
            ) {

                $data[$emailField] =
                    mb_strtolower(
                        $data[$emailField],
                        'UTF-8'
                    );
            }
        }


        /*
        * =========================================================
        * TELÉFONOS
        * =========================================================
        *
        * Por ahora no eliminamos +, espacios o guiones
        * porque podrían ser útiles visualmente.
        *
        * Solamente limpiamos espacios sobrantes.
        */

        $phoneFields = [
            'phone',
            'father_phone',
            'mother_phone',
            'guardian_phone',
        ];


        foreach (
            $phoneFields
            as $phoneField
        ) {

            if (
                !empty(
                    $data[$phoneField]
                )
            ) {

                $data[$phoneField] =
                    trim(
                        $data[$phoneField]
                    );
            }
        }


        /*
        * =========================================================
        * CÓDIGO POSTAL
        * =========================================================
        */

        if (
            !empty(
                $data['postal_code']
            )
        ) {

            $data['postal_code'] =
                preg_replace(
                    '/\s+/',
                    '',
                    $data['postal_code']
                );
        }


        /*
        * =========================================================
        * SEXO
        * =========================================================
        *
        * El formulario utilizará:
        *
        * male
        * female
        * other
        * unspecified
        */

        if (
            !empty(
                $data['sex']
            )
        ) {

            $data['sex'] =
                mb_strtolower(
                    $data['sex'],
                    'UTF-8'
                );
        }


        return $data;
    }


    private function getSchool(): School
    {
        return School::query()
            ->where('active', true)
            ->orderBy('id')
            ->firstOrFail();
    }

    private function getActivePeriod(
        int $schoolId
    ): ?AcademicPeriod {
        return AcademicPeriod::query()
            ->where('school_id', $schoolId)
            ->where('active', true)
            ->orderByDesc('start_date')
            ->first();
    }

    private function normalizeEnrollment(
        string $value
    ): string {
        return strtoupper(
            preg_replace(
                '/\s+/',
                '',
                trim($value)
            )
        );
    }


    private function csvStudentProfileData(
        array $data
    ): array {
        /*
         * Los campos aceptados corresponden al formulario actual
         * del alumno.
         *
         * Si una columna NO existe en el CSV, no tocamos ese dato
         * en un alumno existente.
         *
         * Si la columna existe pero viene vacía, se guarda NULL.
         */
        $fields = [
            'full_name',
            'first_name',
            'paternal_last_name',
            'maternal_last_name',

            'curp',
            'birth_date',
            'sex',

            'phone',
            'email',

            'address_street',
            'address_number',
            'address_neighborhood',
            'address_city',
            'address_state',
            'postal_code',

            'father_name',
            'father_phone',
            'father_email',

            'mother_name',
            'mother_phone',
            'mother_email',

            'guardian_name',
            'guardian_relationship',
            'guardian_phone',
            'guardian_email',
        ];


        $profile =
            [];


        foreach (
            $fields
            as $field
        ) {
            if (
                !array_key_exists(
                    $field,
                    $data
                )
            ) {
                continue;
            }


            $value =
                $this
                    ->nullableCsvValue(
                        $data[
                            $field
                        ]
                    );


            if (
                $field ===
                'birth_date'
            ) {
                $value =
                    $this
                        ->normalizeCsvDate(
                            $value
                        );
            }


            if (
                $field ===
                'sex'
            ) {
                $value =
                    $this
                        ->normalizeCsvSex(
                            $value
                        );
            }


            if (
                $field ===
                'curp' &&
                $value !== null
            ) {
                $value =
                    strtoupper(
                        preg_replace(
                            '/\s+/',
                            '',
                            $value
                        )
                    );
            }


            if (
                in_array(
                    $field,
                    [
                        'email',
                        'father_email',
                        'mother_email',
                        'guardian_email',
                    ],
                    true
                ) &&
                $value !== null
            ) {
                $value =
                    mb_strtolower(
                        $value,
                        'UTF-8'
                    );
            }


            if (
                $field ===
                'postal_code' &&
                $value !== null
            ) {
                $value =
                    preg_replace(
                        '/\s+/',
                        '',
                        $value
                    );
            }


            $profile[
                $field
            ] =
                $value;
        }


        return $profile;
    }


    private function buildFullNameFromParts(
        array $profileData
    ): string {
        return trim(
            implode(
                ' ',
                array_filter(
                    [
                        $profileData[
                            'first_name'
                        ] ?? null,

                        $profileData[
                            'paternal_last_name'
                        ] ?? null,

                        $profileData[
                            'maternal_last_name'
                        ] ?? null,
                    ],
                    fn ($value) =>
                        $value !== null &&
                        trim(
                            (string) $value
                        ) !== ''
                )
            )
        );
    }


    private function csvAcademicStatus(
        array $data
    ): string {
        $rawStatus =
            $data[
                'academic_status'
            ]
            ??
            $data[
                'active'
            ]
            ??
            null;


        if (
            $rawStatus === null ||
            trim(
                (string) $rawStatus
            ) === ''
        ) {
            return Student::STATUS_ACTIVE;
        }


        $value =
            mb_strtolower(
                trim(
                    (string) $rawStatus
                ),
                'UTF-8'
            );


        $value =
            strtr(
                $value,
                [
                    'á' => 'a',
                    'é' => 'e',
                    'í' => 'i',
                    'ó' => 'o',
                    'ú' => 'u',
                ]
            );


        return match (
            $value
        ) {
            'active',
            'activo',
            'activa',
            'vigente',
            'si',
            'sí',
            '1',
            'true' =>
                Student::STATUS_ACTIVE,

            'temporary_leave',
            'baja_temporal',
            'baja temporal',
            'temporal' =>
                Student::STATUS_TEMPORARY_LEAVE,

            'graduated',
            'graduado',
            'graduada',
            'egresado',
            'egresada' =>
                Student::STATUS_GRADUATED,

            'withdrawn',
            'baja',
            'inactivo',
            'inactiva',
            'no',
            '0',
            'false' =>
                Student::STATUS_WITHDRAWN,

            default =>
                Student::STATUS_ACTIVE,
        };
    }


    private function normalizeCsvDate(
        ?string $value
    ): ?string {
        if (
            $value === null ||
            trim(
                $value
            ) === ''
        ) {
            return null;
        }


        $value =
            trim(
                $value
            );


        $formats = [
            'Y-m-d',
            'd/m/Y',
            'd-m-Y',
            'Y/m/d',
        ];


        foreach (
            $formats
            as $format
        ) {
            try {
                $date =
                    Carbon::createFromFormat(
                        $format,
                        $value
                    );


                if (
                    $date &&
                    $date
                        ->format(
                            $format
                        ) ===
                    $value
                ) {
                    return $date
                        ->format(
                            'Y-m-d'
                        );
                }
            } catch (
                \Throwable $exception
            ) {
                /*
                 * Probamos el siguiente formato.
                 */
            }
        }


        throw new \RuntimeException(
            "Fecha de nacimiento inválida: {$value}."
        );
    }


    private function normalizeCsvSex(
        ?string $value
    ): ?string {
        if (
            $value === null ||
            trim(
                $value
            ) === ''
        ) {
            return null;
        }


        $normalized =
            mb_strtolower(
                trim(
                    $value
                ),
                'UTF-8'
            );


        $normalized =
            strtr(
                $normalized,
                [
                    'á' => 'a',
                    'é' => 'e',
                    'í' => 'i',
                    'ó' => 'o',
                    'ú' => 'u',
                ]
            );


        return match (
            $normalized
        ) {
            'm',
            'masculino',
            'hombre',
            'male' =>
                'male',

            'f',
            'femenino',
            'mujer',
            'female' =>
                'female',

            'otro',
            'otra',
            'other' =>
                'other',

            'sin especificar',
            'no especificado',
            'unspecified' =>
                'unspecified',

            default =>
                $normalized,
        };
    }


    private function nullableCsvValue(
        mixed $value
    ): ?string {
        if (
            $value === null
        ) {
            return null;
        }


        $value =
            trim(
                (string) $value
            );


        return
            $value === ''
                ? null
                : $value;
    }


    private function normalizeHeader(
        string $value
    ): string {
        $value =
            preg_replace(
                '/^\xEF\xBB\xBF/',
                '',
                trim(
                    $value
                )
            );


        $value =
            mb_strtolower(
                $value,
                'UTF-8'
            );


        $value =
            strtr(
                $value,
                [
                    'á' => 'a',
                    'é' => 'e',
                    'í' => 'i',
                    'ó' => 'o',
                    'ú' => 'u',
                    'ñ' => 'n',
                ]
            );


        $value =
            preg_replace(
                '/[^a-z0-9_]+/u',
                '_',
                $value
            );


        $value =
            trim(
                $value,
                '_'
            );


        /*
         * =========================================================
         * ALIAS DE COLUMNAS
         * =========================================================
         *
         * Aceptamos encabezados en español, los nombres internos
         * de Laravel y varios nombres comunes usados en Excel.
         */
        $aliases = [

            /*
             * Matrícula
             */
            'matricula' =>
                'matricula',

            'enrollment' =>
                'matricula',

            'numero_control' =>
                'matricula',

            'numero_de_control' =>
                'matricula',

            'no_control' =>
                'matricula',


            /*
             * Nombre
             */
            'nombre' =>
                'full_name',

            'nombre_completo' =>
                'full_name',

            'full_name' =>
                'full_name',

            'nombres' =>
                'first_name',

            'first_name' =>
                'first_name',

            'apellido_paterno' =>
                'paternal_last_name',

            'paternal_last_name' =>
                'paternal_last_name',

            'apellido_materno' =>
                'maternal_last_name',

            'maternal_last_name' =>
                'maternal_last_name',


            /*
             * Identificación
             */
            'curp' =>
                'curp',

            'fecha_nacimiento' =>
                'birth_date',

            'fecha_de_nacimiento' =>
                'birth_date',

            'birth_date' =>
                'birth_date',

            'sexo' =>
                'sex',

            'sex' =>
                'sex',


            /*
             * Contacto
             */
            'telefono' =>
                'phone',

            'telefono_alumno' =>
                'phone',

            'phone' =>
                'phone',

            'correo' =>
                'email',

            'correo_electronico' =>
                'email',

            'email' =>
                'email',


            /*
             * Domicilio
             */
            'calle' =>
                'address_street',

            'address_street' =>
                'address_street',

            'numero' =>
                'address_number',

            'numero_domicilio' =>
                'address_number',

            'address_number' =>
                'address_number',

            'colonia' =>
                'address_neighborhood',

            'address_neighborhood' =>
                'address_neighborhood',

            'ciudad' =>
                'address_city',

            'municipio' =>
                'address_city',

            'address_city' =>
                'address_city',

            'estado' =>
                'address_state',

            'address_state' =>
                'address_state',

            'codigo_postal' =>
                'postal_code',

            'cp' =>
                'postal_code',

            'postal_code' =>
                'postal_code',


            /*
             * Padre
             */
            'padre' =>
                'father_name',

            'nombre_padre' =>
                'father_name',

            'nombre_del_padre' =>
                'father_name',

            'father_name' =>
                'father_name',

            'telefono_padre' =>
                'father_phone',

            'father_phone' =>
                'father_phone',

            'correo_padre' =>
                'father_email',

            'email_padre' =>
                'father_email',

            'father_email' =>
                'father_email',


            /*
             * Madre
             */
            'madre' =>
                'mother_name',

            'nombre_madre' =>
                'mother_name',

            'nombre_de_la_madre' =>
                'mother_name',

            'mother_name' =>
                'mother_name',

            'telefono_madre' =>
                'mother_phone',

            'mother_phone' =>
                'mother_phone',

            'correo_madre' =>
                'mother_email',

            'email_madre' =>
                'mother_email',

            'mother_email' =>
                'mother_email',


            /*
             * Tutor / responsable
             */
            'tutor' =>
                'guardian_name',

            'responsable' =>
                'guardian_name',

            'nombre_tutor' =>
                'guardian_name',

            'guardian_name' =>
                'guardian_name',

            'parentesco' =>
                'guardian_relationship',

            'parentesco_tutor' =>
                'guardian_relationship',

            'guardian_relationship' =>
                'guardian_relationship',

            'telefono_tutor' =>
                'guardian_phone',

            'telefono_responsable' =>
                'guardian_phone',

            'guardian_phone' =>
                'guardian_phone',

            'correo_tutor' =>
                'guardian_email',

            'email_tutor' =>
                'guardian_email',

            'guardian_email' =>
                'guardian_email',


            /*
             * Académico
             */
            'grupo' =>
                'grupo',

            'group' =>
                'grupo',

            'grado' =>
                'grado',

            'grade' =>
                'grado',

            'turno' =>
                'turno',

            'shift' =>
                'turno',

            'programa' =>
                'programa',

            'carrera' =>
                'programa',

            'curso' =>
                'programa',

            'program' =>
                'programa',


            /*
             * Estatus
             */
            'activo' =>
                'active',

            'active' =>
                'active',

            'estatus' =>
                'academic_status',

            'estatus_academico' =>
                'academic_status',

            'academic_status' =>
                'academic_status',
        ];


        return
            $aliases[
                $value
            ]
            ??
            $value;
    }
}