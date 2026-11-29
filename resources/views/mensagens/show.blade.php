@extends('layouts.admin')

@section('title', 'Visualizar contato')

@section('breadcrumb')
    <x-admin.breadcrumb :items="[
        ['label' => 'Início', 'url' => route('admin')],
        ['label' => 'Contato', 'url' => route('mensagens.index')],
        ['label' => 'Visualizar contato'],
    ]" />
@endsection

@section('content')
<div class="admin-ui-page admin-ui-page-narrow">
    <div class="admin-ui-intro">
        <div class="admin-ui-intro-copy">
            <h1 class="admin-ui-title">Visualizar contato</h1>
        </div>
        <a href="{{ route('mensagens.index') }}" class="admin-ui-btn admin-ui-btn-secondary" aria-label="Voltar">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            <span class="admin-ui-mobile-hide">Voltar</span>
        </a>
    </div>

    <div class="admin-ui-card admin-ui-detail-card">
        <div class="admin-ui-detail-head">
            <div class="admin-ui-media-copy">
                <h2 class="admin-ui-card-title mb-0 text-break">{{ $mensagem->name ?: 'Não informado' }}</h2>
                <p class="admin-ui-subtitle text-break">{{ $mensagem->email ?: 'Não informado' }}</p>
            </div>
            <x-admin.reading-badge :read="$mensagem->read" class="ms-auto flex-shrink-0" />
        </div>

        <div class="admin-ui-detail-grid">
            <div class="admin-ui-detail-item admin-ui-detail-full">
                <strong>Mensagem</strong>
                <p class="admin-ui-detail-text">{{ $mensagem->message ?: 'Não informado' }}</p>
            </div>
            <div class="admin-ui-detail-item admin-ui-detail-full">
                <strong>Anexos</strong>
                @if ($attachments = json_decode($mensagem->attachments ?? '[]', true))
                    <ul class="mb-0 ps-3">
                        @foreach ($attachments as $attachment)
                            <li class="text-break">
                                <a href="{{ asset($attachment) }}" class="admin-ui-link" target="_blank" rel="noopener">{{ basename($attachment) }}</a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p>Não há anexos.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
