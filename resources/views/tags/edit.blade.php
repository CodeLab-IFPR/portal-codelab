@extends('layouts.admin')

@section('title', 'Editar tag')

@section('breadcrumb')
    <x-admin.breadcrumb :items="[
        ['label' => 'Início', 'url' => route('admin')],
        ['label' => 'Tags', 'url' => route('tags.index')],
        ['label' => 'Editar tag'],
    ]" />
@endsection

@section('content')
<div class="admin-ui-page admin-ui-page-narrow">
    <div class="admin-ui-intro">
        <div class="admin-ui-intro-copy">
            <h1 class="admin-ui-title">Editar tag</h1>
        </div>
        <a href="{{ route('tags.index') }}" class="admin-ui-btn admin-ui-btn-secondary" aria-label="Voltar">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            <span class="admin-ui-mobile-hide">Voltar</span>
        </a>
    </div>

    <hr class="admin-ui-divider">

    <form action="{{ route('tags.update', $tag) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="admin-ui-card admin-ui-card-form admin-ui-grid">
            <div class="admin-ui-field">
                <label for="inputTag" class="admin-ui-label">Tag</label>
                <input type="text" name="name" id="inputTag" class="admin-ui-input @error('name') is-invalid @enderror" placeholder="Digite uma tag..." value="{{ old('name', $tag->name) }}" required>
                @error('name')
                    <div class="admin-ui-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="admin-ui-actions">
            <a href="{{ route('tags.index') }}" class="admin-ui-btn admin-ui-btn-secondary">Voltar</a>
            <button type="submit" class="admin-ui-btn admin-ui-btn-primary">
                <i class="fa-regular fa-floppy-disk" aria-hidden="true"></i> Salvar
            </button>
        </div>
    </form>
</div>


@endsection
