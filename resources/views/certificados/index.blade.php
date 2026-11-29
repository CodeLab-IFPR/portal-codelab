@extends('layouts.admin')

@section('title', 'Certificados')

@section('content')
<div class="admin-ui-page admin-ui-page-fluid">
    <div class="admin-ui-intro">
        <div class="admin-ui-intro-copy">
            <h1 class="admin-ui-title">Certificados</h1>
        </div>
        @can('Criar Certificado')
            <a class="admin-ui-btn admin-ui-btn-primary" href="{{ route('certificados.create') }}" aria-label="Novo certificado">
                <i class="fa fa-plus" aria-hidden="true"></i>
                <span class="admin-ui-mobile-hide">Novo certificado</span>
            </a>
        @endcan
    </div>
    <hr class="admin-ui-divider">

    @if(session('success'))
        <div id="alert" class="alert alert-success alert-dismissible fade show" role="alert">
            <div class="alert-content"><strong>{{ session('success') }}</strong></div>
            <div class="progress-bar-container"><div id="progress-bar" class="progress-bar"></div></div>
        </div>
    @endif

    <div class="admin-ui-searchbar">
        <x-admin.search :action="route('certificados.index')" label="Buscar certificados" />
    </div>
    <div id="certificados-table-container">
        @include('certificados.table', ['certificados' => $certificados])
    </div>
</div>

<x-admin.delete-modal>
        <p>Tem certeza de que deseja excluir este certificado? Esta ação não pode ser desfeita.</p>
        <div id="certificado-info" class="admin-ui-delete-modal-details">
            <p><strong>Nome:</strong> <span id="certificado-nome"></span></p>
            <p><strong>Descrição:</strong> <span id="certificado-descricao"></span></p>
            <p><strong>Horas:</strong> <span id="certificado-horas"></span></p>
            <p><strong>Data:</strong> <span id="certificado-data"></span></p>
            <p><strong>Token:</strong> <span id="certificado-token"></span></p>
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
            var horas = $(this).data('horas');
            var data = $(this).data('data');
            var token = $(this).data('token');

            $('#certificado-nome').text(nome);
            $('#certificado-descricao').text(descricao);
            $('#certificado-horas').text(horas);
            $('#certificado-data').text(data);
            $('#certificado-token').text(token);

            $('#confirmDeleteButton').data('url', url);
            $('#confirmDeleteModal').modal('show', this);
        });

        $('#confirmDeleteButton').on('click', function () {
            var url = $(this).data('url');
            $.ajax({
                url: url,
                method: 'DELETE',
                success: function () {
                    window.location.assign(@json($certificados->count() === 1 ? ($certificados->previousPageUrl() ?? request()->fullUrl()) : request()->fullUrl()));
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('Ocorreu um erro ao tentar excluir o certificado.');
                }
            });
        });
    });
</script>
@endsection
