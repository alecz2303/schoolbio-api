@extends('layouts.admin')

@section('title', 'Editar grupo - SchoolBio')

@section('content')

<div class="page-header">

    <div>

        <h1 class="page-title">
            Editar grupo
        </h1>

        <div class="page-description">
            {{ $group->name }}
        </div>

    </div>

</div>


<form
    method="POST"
    action="{{ route(
        'admin.groups.update',
        $group
    ) }}"
>
    @csrf
    @method('PUT')

    @include(
        'admin.groups._form',
        [
            'group' => $group,
        ]
    )

</form>

@endsection