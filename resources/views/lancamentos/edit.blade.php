@extends('layouts.admin')

@section('title', 'Editar lançamento')

@section('breadcrumb')
    <x-admin.breadcrumb :items="[
        ['label' => 'Início', 'url' => route('admin')],
        ['label' => 'Lançamentos', 'url' => route('lancamentos.index')],
        ['label' => 'Editar lançamento'],
    ]" />
@endsection

@section('content')
<div class="admin-ui-page admin-ui-page-narrow">
    <div class="admin-ui-intro">
        <div class="admin-ui-intro-copy">
            <h1 class="admin-ui-title">Editar lançamento</h1>
        </div>
        <a href="{{ route('lancamentos.index') }}" class="admin-ui-btn admin-ui-btn-secondary" aria-label="Voltar">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            <span class="admin-ui-mobile-hide">Voltar</span>
        </a>
    </div>

    <hr class="admin-ui-divider">

    <form id="lancamento-form" action="{{ route('lancamentos.update', $lancamento) }}" method="POST">
        @csrf
        @method('PUT')
        @include('lancamentos.form-fields')

        <div class="admin-ui-actions">
            <a href="{{ route('lancamentos.index') }}" class="admin-ui-btn admin-ui-btn-secondary">Voltar</a>
            <button type="submit" class="admin-ui-btn admin-ui-btn-primary">
                <i class="fa-regular fa-floppy-disk" aria-hidden="true"></i> Salvar
            </button>
        </div>
    </form>
</div>

@endsection
