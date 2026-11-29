@extends('layouts.admin')

@section('title', 'Serviços')

@section('breadcrumb')
    <x-admin.breadcrumb :items="[
        ['label' => 'Início', 'url' => route('admin')],
        ['label' => 'Serviços'],
    ]" />
@endsection

@section('content')
<div class="admin-ui-page admin-ui-page-fluid">
    <div class="admin-ui-intro">
        <div class="admin-ui-intro-copy">
            <h1 class="admin-ui-title">Serviços</h1>
        </div>
        @can('Criar Serviço')
            <a href="{{ route('servicos.create') }}" class="admin-ui-btn admin-ui-btn-primary" aria-label="Novo serviço">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                <span class="admin-ui-mobile-hide">Novo serviço</span>
            </a>
        @endcan
    </div>

    <hr class="admin-ui-divider">

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <div class="admin-ui-searchbar">
        <x-admin.search :action="route('servicos.index')" label="Buscar serviços" />
    </div>

    <div class="admin-ui-table-card admin-ui-card">
        @include('servicos.table')
    </div>

    <x-admin.paginator :paginator="$servicos" />
</div>

@can('Deletar Serviço')
<x-admin.delete-modal>
        <p>Tem certeza de que deseja excluir este serviço? Esta ação não pode ser desfeita.</p>
        <div id="servico-info" class="admin-ui-delete-modal-details">
            <p><strong>Descrição:</strong> <span id="servico-descricao"></span></p>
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
            var descricao = $(this).data('descricao');

            $('#servico-descricao').text(descricao);

            $('#confirmDeleteButton').data('url', url);
            $('#confirmDeleteModal').modal('show', this);
        });

        $('#confirmDeleteButton').on('click', function () {
            var url = $(this).data('url');
            $.ajax({
                url: url,
                method: 'DELETE',
                success: function (response) {
                    window.location.assign(@json($servicos->count() === 1 ? ($servicos->previousPageUrl() ?? request()->fullUrl()) : request()->fullUrl()));
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('Ocorreu um erro ao tentar excluir o serviço.');
                }
            });
        });
    });
</script>
@endcan
@endsection
