@extends('layouts.admin')

@section('title', 'Tags')

@section('breadcrumb')
    <x-admin.breadcrumb :items="[
        ['label' => 'Início', 'url' => route('admin')],
        ['label' => 'Tags'],
    ]" />
@endsection

@section('content')
<div class="admin-ui-page admin-ui-page-fluid">
    <div class="admin-ui-intro">
        <div class="admin-ui-intro-copy">
            <h1 class="admin-ui-title">Tags</h1>
        </div>
        <a href="{{ route('tags.create') }}" class="admin-ui-btn admin-ui-btn-primary" aria-label="Nova tag">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            <span class="admin-ui-mobile-hide">Nova tag</span>
        </a>
    </div>

    <hr class="admin-ui-divider">

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <div class="admin-ui-searchbar">
        <x-admin.search :action="route('tags.index')" label="Buscar tags" />
    </div>

    <div class="admin-ui-table-card admin-ui-card">
        @include('tags.table')
    </div>

    <x-admin.paginator :paginator="$tags" />
</div>

<x-admin.delete-modal>
        <p>Tem certeza de que deseja excluir esta tag? Esta ação não pode ser desfeita.</p>
        <div id="tag-info" class="admin-ui-delete-modal-details">
            <p><strong>Nome:</strong> <span id="tag-nome"></span></p>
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
            var name = $(this).data('name');

            $('#tag-nome').text(name);

            $('#confirmDeleteButton').data('url', url);
            $('#confirmDeleteModal').modal('show', this);
        });

        $('#confirmDeleteButton').on('click', function () {
            var url = $(this).data('url');
            $.ajax({
                url: url,
                method: 'DELETE',
                success: function (response) {
                    window.location.assign(@json($tags->count() === 1 ? ($tags->previousPageUrl() ?? request()->fullUrl()) : request()->fullUrl()));
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('Ocorreu um erro ao tentar excluir a tag.');
                }
            });
        });
    });
</script>
@endsection