@extends('layouts.admin')

@section('title', 'Projetos')

@section('breadcrumb')
    <x-admin.breadcrumb :items="[
        ['label' => 'Início', 'url' => route('admin')],
        ['label' => 'Projetos'],
    ]" />
@endsection

@section('content')
<div class="admin-ui-page admin-ui-page-fluid">
    <div class="admin-ui-intro">
        <div class="admin-ui-intro-copy">
            <h1 class="admin-ui-title">Projetos</h1>
        </div>
        @can('Criar Projeto')
            <a href="{{ route('projetos.create') }}" class="admin-ui-btn admin-ui-btn-primary" aria-label="Novo projeto">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                <span class="admin-ui-mobile-hide">Novo projeto</span>
            </a>
        @endcan
    </div>

    <hr class="admin-ui-divider">

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <div class="admin-ui-searchbar">
        <x-admin.search :action="route('projetos.index')" label="Buscar projetos" />
    </div>

    <div class="admin-ui-table-card admin-ui-card" role="region" aria-label="Projetos cadastrados" tabindex="0">
        @include('projetos.table')
    </div>

    <x-admin.paginator :paginator="$projetos" />
</div>

@can('Deletar Projeto')
<x-admin.delete-modal>
        <p>Tem certeza de que deseja excluir este projeto? Esta ação não pode ser desfeita.</p>
        <div id="projeto-info" class="admin-ui-delete-modal-details">
            <p><strong>Nome:</strong> <span id="projeto-nome"></span></p>
            <p><strong>Descrição:</strong> <span id="projeto-descricao"></span></p>
        </div>
</x-admin.delete-modal>

<script>
    $(document).ready(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('body').on('click', '.btn-delete', function (e) {
            e.preventDefault();
            var url = $(this).data('url');
            var nome = $(this).data('nome');
            var descricao = $(this).data('descricao');

            $('#projeto-nome').text(nome);
            $('#projeto-descricao').text(descricao);

            $('#confirmDeleteButton').data('url', url);
            $('#confirmDeleteModal').modal('show', this);
        });

        $('#confirmDeleteButton').on('click', function () {
            var url = $(this).data('url');
            $.ajax({
                url: url,
                method: 'DELETE',
                success: function (response) {
                    window.location.assign(@json($projetos->count() === 1 ? ($projetos->previousPageUrl() ?? request()->fullUrl()) : request()->fullUrl()));
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('Ocorreu um erro ao tentar excluir o projeto.');
                }
            });
        });
    });
</script>
@endcan
@endsection
