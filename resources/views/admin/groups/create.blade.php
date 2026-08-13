@extends('layouts.admin')

@section('title', 'Nuevo grupo - SchoolBio')

@section('content')

<div class="page-header">

    <div>

        <h1 class="page-title">
            Nuevo grupo
        </h1>

        <div class="page-description">
            Registra un nuevo grupo académico en SchoolBio.
        </div>

    </div>

</div>


<form
    method="POST"
    action="{{ route('admin.groups.store') }}"
>
    @csrf

    @include(
        'admin.groups._form',
        [
            'group' => null,
        ]
    )

</form>

@endsection