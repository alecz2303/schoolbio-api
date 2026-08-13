@extends('layouts.admin')

@section('title', 'Nuevo alumno - SchoolBio')

@section('content')

<div class="page-header">

    <div>

        <h1 class="page-title">
            Nuevo alumno
        </h1>

        <div class="page-description">
            Registra un alumno en SchoolBio.
        </div>

    </div>

</div>


<form
    method="POST"
    action="{{ route('admin.students.store') }}"
>
    @csrf

    @include(
        'admin.students._form',
        [
            'student' => null,
            'currentEnrollment' => null,
        ]
    )

</form>

@endsection