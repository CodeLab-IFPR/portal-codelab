@extends('layouts.admin')

@section('title')
Notícias
@endsection

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ route('admin') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Notícias</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="admin-ui-page admin-ui-page-fluid">
    <div class="admin-ui-intro">
        <div class="admin-ui-intro-copy">
            <h1 class="admin-ui-title">Notícias</h1>
        </div>
        <a class="admin-ui-btn admin-ui-btn-primary" href="{{ route('noticias.create') }}">
            <i class="fa fa-plus"></i>
            <span class="admin-ui-mobile-hide">Nova notícia</span>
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
        <x-admin.search :action="route('noticias.index')" label="Buscar notícias" />
    </div>

    <div class="admin-ui-table-card admin-ui-card">
        <div id="noticias-table-container">
            @include('noticias.table', ['noticias' => $noticias])
        </div>
    </div>

    <div id="noticias-pagination-container">
        <x-admin.paginator :paginator="$noticias->withQueryString()" />
    </div>
</div>

<x-admin.delete-modal>
        <p>Tem certeza de que deseja excluir esta notícia? Esta ação não pode ser desfeita.</p>
        <div id="noticia-info" class="admin-ui-delete-modal-details">
            <p><strong>Título:</strong> <span id="noticia-titulo"></span></p>
            <p><strong>Autor:</strong> <span id="noticia-autor"></span></p>
            <p><strong>Categoria:</strong> <span id="noticia-categoria"></span></p>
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
            var titulo = $(this).data('titulo');
            var autor = $(this).data('autor');
            var categoria = $(this).data('categoria');

            $('#noticia-titulo').text(titulo);
            $('#noticia-autor').text(autor);
            $('#noticia-categoria').text(categoria);

            $('#confirmDeleteButton').data('url', url);
            $('#confirmDeleteModal').modal('show', this);
        });

        $('#confirmDeleteButton').on('click', function () {
            var url = $(this).data('url');
            $.ajax({
                url: url,
                method: 'DELETE',
                success: function () {
                    window.location.assign(@json($noticias->count() === 1 ? ($noticias->previousPageUrl() ?? request()->fullUrl()) : request()->fullUrl()));
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('Ocorreu um erro ao tentar excluir a notícia.');
                }
            });
        });
    });
</script>
@endsection
