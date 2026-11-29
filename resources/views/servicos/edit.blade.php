@extends('layouts.admin')

@section('title', 'Editar serviço')

@section('breadcrumb')
    <x-admin.breadcrumb :items="[
        ['label' => 'Início', 'url' => route('admin')],
        ['label' => 'Serviços', 'url' => route('servicos.index')],
        ['label' => 'Editar serviço'],
    ]" />
@endsection

@section('content')
<div class="admin-ui-page admin-ui-page-narrow">
    <div class="admin-ui-intro">
        <div class="admin-ui-intro-copy">
            <h1 class="admin-ui-title">Editar serviço</h1>
        </div>
        <a href="{{ route('servicos.index') }}" class="admin-ui-btn admin-ui-btn-secondary" aria-label="Voltar">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            <span class="admin-ui-mobile-hide">Voltar</span>
        </a>
    </div>

    <hr class="admin-ui-divider">

    <form action="{{ route('servicos.update', $servico) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="admin-ui-card admin-ui-card-form admin-ui-grid">
            <div class="admin-ui-field">
                <label for="descricao" class="admin-ui-label">Descrição</label>
                <input type="text" name="descricao" id="descricao" class="admin-ui-input @error('descricao') is-invalid @enderror" placeholder="Digite a descrição do serviço..." value="{{ old('descricao', $servico->descricao) }}" required>
                @error('descricao')
                    <div class="admin-ui-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="admin-ui-actions">
            <a href="{{ route('servicos.index') }}" class="admin-ui-btn admin-ui-btn-secondary">Voltar</a>
            <button type="submit" class="admin-ui-btn admin-ui-btn-primary">
                <i class="fa-regular fa-floppy-disk" aria-hidden="true"></i> Salvar
            </button>
        </div>
    </form>
</div>
@endsection
