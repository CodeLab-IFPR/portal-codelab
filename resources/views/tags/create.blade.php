@extends('layouts.admin')

@section('title', 'Nova tag')

@section('breadcrumb')
    <x-admin.breadcrumb :items="[
        ['label' => 'Início', 'url' => route('admin')],
        ['label' => 'Tags', 'url' => route('tags.index')],
        ['label' => 'Nova tag'],
    ]" />
@endsection

@section('content')
<div class="admin-ui-page admin-ui-page-narrow">
    <div class="admin-ui-intro">
        <div class="admin-ui-intro-copy">
            <h1 class="admin-ui-title">Nova tag</h1>
        </div>
        <a href="{{ route('tags.index') }}" class="admin-ui-btn admin-ui-btn-secondary" aria-label="Voltar">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            <span class="admin-ui-mobile-hide">Voltar</span>
        </a>
    </div>

    <hr class="admin-ui-divider">

    <form action="{{ route('tags.store') }}" method="POST">
        @csrf

        <div class="admin-ui-card admin-ui-card-form admin-ui-grid">
            <div id="tags-container" class="admin-ui-grid">
                @foreach (old('tags', ['']) ?: [''] as $index => $tag)
                    <div class="admin-ui-field">
                        <label for="inputTag{{ $index }}" class="admin-ui-label {{ $loop->first ? '' : 'visually-hidden' }}">Tag</label>
                        <input type="text" name="tags[]" class="admin-ui-input @error('tags.'.$index) is-invalid @enderror" id="inputTag{{ $index }}" placeholder="Digite uma tag..." value="{{ $tag }}" aria-describedby="tag-keyboard-help">
                        @error('tags.'.$index)
                            <div class="admin-ui-error">{{ $message }}</div>
                        @enderror
                    </div>
                @endforeach
            </div>
            <p id="tag-keyboard-help" class="admin-ui-helper">Pressione Enter para adicionar outra tag.</p>
            @error('tags')
                <div class="admin-ui-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="admin-ui-actions">
            <a href="{{ route('tags.index') }}" class="admin-ui-btn admin-ui-btn-secondary">Voltar</a>
            <button type="submit" class="admin-ui-btn admin-ui-btn-primary">
                <i class="fa-regular fa-floppy-disk" aria-hidden="true"></i> Salvar
            </button>
        </div>
    </form>
</div>



<script>
    document.getElementById('tags-container').addEventListener('keydown', (event) => {
        if (event.key !== 'Enter' || event.isComposing) return;
        event.preventDefault();

        const container = event.currentTarget;
        container.querySelectorAll('input').forEach((input) => {
            if (input.value.trim() === '') input.parentElement.remove();
        });

        container.insertAdjacentHTML('beforeend', '<div class="admin-ui-field"><input type="text" name="tags[]" class="admin-ui-input" placeholder="Digite uma tag..." aria-label="Tag" aria-describedby="tag-keyboard-help"></div>');
        container.lastElementChild.querySelector('input').focus();
    });
</script>
@endsection
