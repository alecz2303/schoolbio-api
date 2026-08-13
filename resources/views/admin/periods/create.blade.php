@extends('layouts.admin')

@section('title', 'Nuevo periodo - SchoolBio')

@section('content')

<div class="page-header">

    <div>

        <h1 class="page-title">
            Nuevo periodo académico
        </h1>

        <div class="page-description">
            Registra un nuevo ciclo académico en SchoolBio.
        </div>

    </div>

</div>


<form
    method="POST"
    action="{{ route('admin.periods.store') }}"
>

    @csrf

    @include(
        'admin.periods._form',
        [
            'period' => null,
        ]
    )

</form>

@endsection