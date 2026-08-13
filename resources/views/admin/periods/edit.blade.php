@extends('layouts.admin')

@section('title', 'Editar periodo - SchoolBio')

@section('content')

<div class="page-header">

    <div>

        <h1 class="page-title">
            Editar periodo académico
        </h1>

        <div class="page-description">
            {{ $period->name }}
        </div>

    </div>

</div>


<form
    method="POST"
    action="{{ route(
        'admin.periods.update',
        $period
    ) }}"
>

    @csrf
    @method('PUT')

    @include(
        'admin.periods._form',
        [
            'period' => $period,
        ]
    )

</form>

@endsection