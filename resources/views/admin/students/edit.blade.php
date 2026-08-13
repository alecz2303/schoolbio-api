@extends('layouts.admin')

@section('title', 'Editar alumno - SchoolBio')

@section('content')

<div class="page-header">

    <div>

        <h1 class="page-title">
            Editar alumno
        </h1>

        <div class="page-description">
            {{ $student->full_name }}
            ·
            {{ $student->enrollment }}
        </div>

    </div>

</div>


<form
    method="POST"
    action="{{ route(
        'admin.students.update',
        $student
    ) }}"
>
    @csrf
    @method('PUT')

    @include(
        'admin.students._form',
        [
            'student' => $student,
            'currentEnrollment' =>
                $currentEnrollment,
        ]
    )

</form>

@endsection