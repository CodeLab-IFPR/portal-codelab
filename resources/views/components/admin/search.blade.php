@props(['action', 'label'])

<form class="admin-ui-search-form" method="GET" action="{{ $action }}" role="search">
    <input class="admin-ui-search-input" type="search" name="search" placeholder="{{ $label }}" aria-label="{{ $label }}" value="{{ request()->string('search')->trim() }}" required>
    @if (request()->string('search')->trim()->isNotEmpty())
        <a href="{{ $action }}" class="admin-ui-btn admin-ui-btn-secondary" aria-label="Limpar busca" title="Limpar busca">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </a>
    @endif
    <button class="admin-ui-btn admin-ui-btn-secondary" type="submit" aria-label="Buscar" @if (request()->string('search')->trim()->isEmpty()) hidden @endif>
        <i class="bi bi-search" aria-hidden="true"></i>
    </button>
</form>
