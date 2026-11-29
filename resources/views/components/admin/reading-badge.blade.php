@props(['read'])

<span {{ $attributes->class(['admin-ui-badge admin-ui-badge-reading', 'admin-ui-badge-neutral' => $read]) }}>
    {{ $read ? 'Lida' : 'Não lida' }}
</span>
