@extends('layouts.admin')

@section('title', 'Novo projeto')

@section('breadcrumb')
    <x-admin.breadcrumb :items="[
        ['label' => 'Início', 'url' => route('admin')],
        ['label' => 'Projetos', 'url' => route('projetos.index')],
        ['label' => 'Novo projeto'],
    ]" />
@endsection

@section('content')
<div class="admin-ui-page admin-ui-page-narrow">
    <div class="admin-ui-intro">
        <div class="admin-ui-intro-copy">
            <h1 class="admin-ui-title">Novo projeto</h1>
        </div>
        <a href="{{ route('projetos.index') }}" class="admin-ui-btn admin-ui-btn-secondary" aria-label="Voltar">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            <span class="admin-ui-mobile-hide">Voltar</span>
        </a>
    </div>

    <hr class="admin-ui-divider">

    <form action="{{ route('projetos.store') }}" method="POST" enctype="multipart/form-data" id="new-project-form">
        @csrf

        @include('projetos.form-fields')

        <div class="admin-ui-actions">
            <a href="{{ route('projetos.index') }}" class="admin-ui-btn admin-ui-btn-secondary">Voltar</a>
            <button type="submit" class="admin-ui-btn admin-ui-btn-primary">
                <i class="fa-regular fa-floppy-disk" aria-hidden="true"></i> Salvar
            </button>
        </div>
    </form>
</div>

<script>
    const projectForm = document.getElementById('new-project-form');
    const saveProject = projectForm.querySelector('button[type="submit"]');
    const saveLabel = saveProject.innerHTML;

    projectForm.addEventListener('submit', (event) => {
        if (saveProject.disabled) {
            event.preventDefault();
            return;
        }

        saveProject.disabled = true;
        saveProject.textContent = 'Salvando…';
    });

    window.addEventListener('pageshow', () => {
        saveProject.disabled = false;
        saveProject.innerHTML = saveLabel;
    });
</script>
@endsection
