@extends('layouts.admin')

<!-- Título -->
@section('title')
Parceiros
@endsection
<!-- Título -->

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('admin') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Parceiros
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>
<div class="admin-ui-page admin-ui-page-fluid">
    <div class="admin-ui-intro">
        <div class="admin-ui-intro-copy">
            <h1 class="admin-ui-title">Parceiros</h1>
        </div>
        <a class="admin-ui-btn admin-ui-btn-primary" href="{{ route('parceiros.create') }}">
            <i class="fa fa-plus"></i>
            <span class="admin-ui-mobile-hide">Novo parceiro</span>
        </a>
    </div>

    <hr class="admin-ui-divider">

    @if(session('success'))
        <div id="alert" class="alert alert-success alert-dismissible fade show" role="alert">
            <div class="alert-content">
                <strong>{{ session('success') }}</strong>
            </div>
            <div class="progress-bar-container">
                <div id="progress-bar" class="progress-bar"></div>
            </div>
        </div>
    @endif

    <div class="admin-ui-searchbar">
        <x-admin.search :action="route('parceiros.index')" label="Buscar parceiros" />
    </div>

    <div class="admin-ui-table-card admin-ui-card">
        <div id="parceiros-table-container">
            @include('parceiros.table', ['parceiros' => $parceiros])
        </div>
    </div>

    <div id="parceiros-pagination-container">
        <x-admin.paginator :paginator="$parceiros->withQueryString()" />
    </div>
</div>

<x-admin.delete-modal>
        <p>Tem certeza de que deseja excluir este parceiro? Esta ação não pode ser desfeita.</p>
        <div id="parceiro-info" class="admin-ui-delete-modal-details">
            <p><strong>Nome:</strong> <span id="parceiro-nome"></span></p>
            <p><strong>Email:</strong> <span id="parceiro-email"></span></p>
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
            var email = $(this).data('email');

            $('#parceiro-nome').text(nome);
            $('#parceiro-email').text(email);

            $('#confirmDeleteButton').data('url', url);
            $('#confirmDeleteModal').modal('show', this);
        });

        $('#confirmDeleteButton').on('click', function () {
            var url = $(this).data('url');
            $.ajax({
                url: url,
                method: 'DELETE',
                success: function () {
                    window.location.assign(@json($parceiros->count() === 1 ? ($parceiros->previousPageUrl() ?? request()->fullUrl()) : request()->fullUrl()));
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('Ocorreu um erro ao tentar excluir o parceiro.');
                }
            });
        });
    });
</script>
@endsection
