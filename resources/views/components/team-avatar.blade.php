@props(['user'])

<div class="position-relative mx-auto mb-3 rounded-circle overflow-hidden"
    style="width:80px; height:80px; background-color:#f8f9fa;">
    <svg class="position-absolute top-50 start-50 translate-middle" width="48" height="48"
        viewBox="0 0 24 24" fill="#6c757d" aria-hidden="true" focusable="false">
        <circle cx="12" cy="7" r="4" />
        <path d="M4 20a8 8 0 0 1 16 0v1H4z" />
    </svg>
    @if (filled($user->imagem))
        <img data-team-avatar-photo src="{{ asset('imagens/users/' . $user->imagem) }}"
            width="80" height="80" style="position:absolute; inset:0; object-fit:cover; background-color:#f8f9fa;"
            alt="{{ $user->alt ?? $user->name }}" hidden>
    @endif
</div>
