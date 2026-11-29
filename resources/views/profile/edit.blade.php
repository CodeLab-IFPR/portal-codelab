@extends('layouts.admin')

@section('title', 'Editar perfil')

@section('content')
    <div class="admin-ui-page admin-ui-page-narrow">
        <div class="admin-ui-intro">
            <div class="admin-ui-intro-copy">
                <h1 class="admin-ui-title">Editar perfil</h1>
            </div>
        </div>
        <hr class="admin-ui-divider">

        @include('profile.partials.update-profile-information-form')
    </div>
@endsection
