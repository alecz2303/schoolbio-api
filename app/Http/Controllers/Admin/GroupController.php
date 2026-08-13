<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\School;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GroupController extends Controller
{
    public function index(Request $request): View
    {
        $school = School::query()
            ->where('active', true)
            ->orderBy('id')
            ->firstOrFail();

        $activePeriod = AcademicPeriod::query()
            ->where('school_id', $school->id)
            ->where('active', true)
            ->orderByDesc('start_date')
            ->first();

        $query = Group::query()
            ->where('school_id', $school->id);

        /*
         * Conteo de alumnos inscritos
         * en el periodo activo.
         */
        if ($activePeriod) {
            $query->withCount([
                'enrollments as active_enrollments_count' =>
                    function ($enrollmentQuery) use ($activePeriod) {
                        $enrollmentQuery
                            ->where(
                                'academic_period_id',
                                $activePeriod->id
                            )
                            ->where(
                                'status',
                                'active'
                            );
                    },
            ]);
        } else {
            $query->withCount([
                'enrollments as active_enrollments_count',
            ]);
        }

        /*
         * Búsqueda.
         */
        if ($request->filled('search')) {
            $search =
                trim($request->search);

            $query->where(
                function ($groupQuery) use ($search) {
                    $groupQuery
                        ->where(
                            'name',
                            'like',
                            "%{$search}%"
                        )
                        ->orWhere(
                            'grade_name',
                            'like',
                            "%{$search}%"
                        )
                        ->orWhere(
                            'program_name',
                            'like',
                            "%{$search}%"
                        );
                }
            );
        }

        /*
         * Turno.
         */
        if ($request->filled('shift')) {
            $query->where(
                'shift_name',
                $request->shift
            );
        }

        /*
         * Programa.
         */
        if ($request->filled('program')) {
            $query->where(
                'program_name',
                $request->program
            );
        }

        /*
         * Estado.
         */
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('active', true);
            }

            if ($request->status === 'inactive') {
                $query->where('active', false);
            }
        }

        $groups = $query
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $shifts = Group::query()
            ->where('school_id', $school->id)
            ->whereNotNull('shift_name')
            ->where('shift_name', '!=', '')
            ->distinct()
            ->orderBy('shift_name')
            ->pluck('shift_name');

        $programs = Group::query()
            ->where('school_id', $school->id)
            ->whereNotNull('program_name')
            ->where('program_name', '!=', '')
            ->distinct()
            ->orderBy('program_name')
            ->pluck('program_name');

        $totalGroups = Group::query()
            ->where('school_id', $school->id)
            ->count();

        $activeGroups = Group::query()
            ->where('school_id', $school->id)
            ->where('active', true)
            ->count();

        $studentsInGroups = 0;

        if ($activePeriod) {
            $studentsInGroups = Enrollment::query()
                ->where('school_id', $school->id)
                ->where(
                    'academic_period_id',
                    $activePeriod->id
                )
                ->where('status', 'active')
                ->count();
        }

        return view(
            'admin.groups.index',
            compact(
                'school',
                'activePeriod',
                'groups',
                'shifts',
                'programs',
                'totalGroups',
                'activeGroups',
                'studentsInGroups'
            )
        );
    }

    public function create(): View
    {
        $school = $this->getSchool();

        return view(
            'admin.groups.create',
            compact('school')
        );
    }

    public function store(
        Request $request
    ): RedirectResponse {
        $school = $this->getSchool();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'grade_name' => [
                'nullable',
                'string',
                'max:100',
            ],

            'shift_name' => [
                'nullable',
                'string',
                'max:100',
            ],

            'program_name' => [
                'nullable',
                'string',
                'max:150',
            ],

            'active' => [
                'required',
                'boolean',
            ],
        ]);

        $name = trim($validated['name']);

        $duplicate = Group::query()
            ->where('school_id', $school->id)
            ->where('name', $name)
            ->exists();

        if ($duplicate) {
            return back()
                ->withErrors([
                    'name' =>
                        'Ya existe un grupo con este nombre.',
                ])
                ->withInput();
        }

        Group::create([
            'school_id' =>
                $school->id,

            'name' =>
                $name,

            'grade_name' =>
                $this->nullableTrim(
                    $validated['grade_name'] ?? null
                ),

            'shift_name' =>
                $this->nullableTrim(
                    $validated['shift_name'] ?? null
                ),

            'program_name' =>
                $this->nullableTrim(
                    $validated['program_name'] ?? null
                ),

            'active' =>
                (bool) $validated['active'],
        ]);

        return redirect()
            ->route('admin.groups.index')
            ->with(
                'success',
                'Grupo registrado correctamente.'
            );
    }

    public function edit(
        Group $group
    ): View {
        $school = $this->getSchool();

        abort_unless(
            $group->school_id === $school->id,
            404
        );

        return view(
            'admin.groups.edit',
            compact(
                'school',
                'group'
            )
        );
    }

    public function update(
        Request $request,
        Group $group
    ): RedirectResponse {
        $school = $this->getSchool();

        abort_unless(
            $group->school_id === $school->id,
            404
        );

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'grade_name' => [
                'nullable',
                'string',
                'max:100',
            ],

            'shift_name' => [
                'nullable',
                'string',
                'max:100',
            ],

            'program_name' => [
                'nullable',
                'string',
                'max:150',
            ],

            'active' => [
                'required',
                'boolean',
            ],
        ]);

        $name = trim($validated['name']);

        $duplicate = Group::query()
            ->where('school_id', $school->id)
            ->where('name', $name)
            ->where('id', '!=', $group->id)
            ->exists();

        if ($duplicate) {
            return back()
                ->withErrors([
                    'name' =>
                        'Ya existe otro grupo con este nombre.',
                ])
                ->withInput();
        }

        $group->update([
            'name' =>
                $name,

            'grade_name' =>
                $this->nullableTrim(
                    $validated['grade_name'] ?? null
                ),

            'shift_name' =>
                $this->nullableTrim(
                    $validated['shift_name'] ?? null
                ),

            'program_name' =>
                $this->nullableTrim(
                    $validated['program_name'] ?? null
                ),

            'active' =>
                (bool) $validated['active'],
        ]);

        return redirect()
            ->route('admin.groups.index')
            ->with(
                'success',
                'Grupo actualizado correctamente.'
            );
    }

    public function toggleStatus(
        Group $group
    ): RedirectResponse {
        $school = $this->getSchool();

        abort_unless(
            $group->school_id === $school->id,
            404
        );

        $newStatus = !$group->active;

        $group->update([
            'active' => $newStatus,
        ]);

        $message = $newStatus
            ? 'Grupo activado correctamente.'
            : 'Grupo desactivado correctamente.';

        return redirect()
            ->route('admin.groups.index')
            ->with(
                'success',
                $message
            );
    }

    private function getSchool(): School
    {
        return School::query()
            ->where('active', true)
            ->orderBy('id')
            ->firstOrFail();
    }

    private function nullableTrim(
        ?string $value
    ): ?string {
        if ($value === null) {
            return null;
        }

        $value = trim($value);

        return $value === ''
            ? null
            : $value;
    }
}