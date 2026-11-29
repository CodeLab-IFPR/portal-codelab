@extends('layouts.admin')

@section('title', 'Contato')

@section('breadcrumb')
    <x-admin.breadcrumb :items="[
        ['label' => 'Início', 'url' => route('admin')],
        ['label' => 'Contato'],
    ]" />
@endsection

@section('content')
<div class="admin-ui-page admin-ui-page-fluid">
    <div class="admin-ui-intro">
        <div class="admin-ui-intro-copy">
            <h1 class="admin-ui-title">Contato</h1>
        </div>
    </div>

    <hr class="admin-ui-divider">

    <div class="admin-ui-searchbar flex-wrap">
        <div id="bulk-actions" class="d-none flex-wrap gap-2" role="group" aria-label="Ações em lote">
            <button type="button" id="mark-read-selected" class="btn btn-primary" title="Marcar selecionadas como lidas" aria-label="Marcar selecionadas como lidas">
                <i class="bi bi-envelope-open text-white" aria-hidden="true"></i>
            </button>
            <button type="button" id="mark-unread-selected" class="btn btn-success" title="Marcar selecionadas como não lidas" aria-label="Marcar selecionadas como não lidas">
                <i class="bi bi-envelope text-white" aria-hidden="true"></i>
            </button>
            <button type="button" id="delete-selected" class="btn btn-danger" title="Excluir selecionadas" aria-label="Excluir selecionadas">
                <i class="bi bi-trash text-white" aria-hidden="true"></i>
            </button>
        </div>
        <x-admin.search :action="route('mensagens.index')" label="Buscar contatos" />
    </div>

    <div class="admin-ui-table-card admin-ui-card" role="region" aria-label="Contatos recebidos" tabindex="0">
        <table class="table admin-ui-table" id="mensagens-table" style="min-width: 0;">
            <thead>
                <tr>
                    <th scope="col" class="align-middle"><input type="checkbox" class="form-check-input mt-0 align-middle" id="select-all" aria-label="Selecionar todos da página"></th>
                    <th scope="col"><span class="visually-hidden">Leitura</span></th>
                    <th scope="col">Nome</th>
                    <th scope="col">Email</th>
                    <th scope="col">Mensagem</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="admin-ui-actions-cell">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mensagens as $mensagem)
                    <tr>
                        <td><input type="checkbox" class="form-check-input message-checkbox" aria-label="Selecionar {{ $mensagem->name }}" data-id="{{ $mensagem->id }}"></td>
                        <td>
                            <button type="button" class="admin-ui-dropdown-toggle toggle-read" data-id="{{ $mensagem->id }}"
                                data-url="{{ route('mensagens.toggleRead', $mensagem->id) }}"
                                aria-label="{{ $mensagem->read ? 'Marcar como não lida' : 'Marcar como lida' }}">
                                <i class="bi {{ $mensagem->read ? 'bi-envelope-open text-primary' : 'bi-envelope text-success' }}" aria-hidden="true"></i>
                            </button>
                        </td>
                        <td class="text-break"><a href="{{ route('mensagens.show', $mensagem->id) }}" class="admin-ui-link fw-bold">{{ $mensagem->name }}</a></td>
                        <td class="text-break"><a href="{{ route('mensagens.show', $mensagem->id) }}" class="admin-ui-link">{{ $mensagem->email }}</a></td>
                        <td class="text-break"><a href="{{ route('mensagens.show', $mensagem->id) }}" class="admin-ui-link">{{ \Illuminate\Support\Str::limit($mensagem->message, 50) }}</a></td>
                        <td>
                            <x-admin.reading-badge :read="$mensagem->read" />
                        </td>
                        <td class="admin-ui-actions-cell">
                            <div class="dropdown">
                                <button class="admin-ui-dropdown-toggle" type="button"
                                    id="dropdownMenuButton{{ $mensagem->id }}" data-bs-toggle="dropdown"
                                    aria-expanded="false" aria-label="Ações">
                                    <i class="bi bi-sliders2" aria-hidden="true"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end admin-ui-actions-menu" aria-labelledby="dropdownMenuButton{{ $mensagem->id }}">
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center"
                                            href="{{ route('mensagens.show', $mensagem->id) }}">
                                            <i class="bi bi-eye admin-ui-action-icon-primary me-2"></i> Visualizar
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" class="dropdown-item d-flex align-items-center btn-mark-read"
                                            data-url="{{ route('mensagens.markRead', $mensagem->id) }}">
                                            <i class="bi bi-check-circle text-success me-2"></i> Marcar como Lida
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" class="dropdown-item d-flex align-items-center btn-mark-unread"
                                            data-url="{{ route('mensagens.markUnread', $mensagem->id) }}">
                                            <i class="bi bi-x-circle text-warning me-2"></i> Marcar como Não Lida
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" class="dropdown-item d-flex align-items-center btn-delete"
                                            data-url="{{ route('mensagens.destroy', $mensagem->id) }}">
                                            <i class="bi bi-trash admin-ui-action-icon-danger me-2"></i> Excluir
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="admin-ui-table-empty">{{ filled(request('search')) ? 'Nenhum resultado encontrado.' : 'Não há mensagens de contato.' }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-admin.paginator :paginator="$mensagens" />
</div>

<x-admin.delete-modal>
    <p id="delete-message"></p>
    <p class="mb-0">Esta ação não pode ser desfeita.</p>
</x-admin.delete-modal>

<script>
$(document).ready(function () {
    const reloadAfterDeletion = (deletedCount) => {
        const previousPageUrl = @json($mensagens->previousPageUrl());
        if (previousPageUrl && deletedCount === {{ $mensagens->count() }}) {
            window.location.assign(previousPageUrl);
            return;
        }
        location.reload();
    };

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    const rowCheckboxes = $('.message-checkbox');
    const selectAll = $('#select-all');
    const bulkActions = $('#bulk-actions');

    const syncSelection = () => {
        const selectedCount = rowCheckboxes.filter(':checked').length;
        bulkActions.toggleClass('d-flex', selectedCount > 0).toggleClass('d-none', selectedCount === 0);
        selectAll.prop('checked', selectedCount > 0 && selectedCount === rowCheckboxes.length);
        selectAll.prop('indeterminate', selectedCount > 0 && selectedCount < rowCheckboxes.length);
    };

    selectAll.on('change', function () {
        rowCheckboxes.prop('checked', this.checked);
        syncSelection();
    });
    rowCheckboxes.on('change', syncSelection);
    window.addEventListener('pageshow', syncSelection);
    syncSelection();

    $('body').on('click', '.toggle-read', function () {
        $.ajax({
            url: $(this).data('url'),
            method: 'POST',
            success: function (response) {
                location.reload();
            },
            error: function (xhr) {
                console.log(xhr.responseText);
                alert('Ocorreu um erro ao tentar alterar o status da mensagem.');
            }
        });
    });

    $('#mark-read-selected').on('click', function () {
        var ids = $('.message-checkbox:checked').map(function () {
            return $(this).data('id');
        }).get();
        if (ids.length > 0) {
            $.ajax({
                url: '/admin/mensagens/markReadSelected',
                method: 'POST',
                data: { ids: ids },
                success: function (response) {
                    location.reload();
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('Ocorreu um erro ao tentar marcar as mensagens como lidas.');
                }
            });
        }
    });

    $('#mark-unread-selected').on('click', function () {
        var ids = $('.message-checkbox:checked').map(function () {
            return $(this).data('id');
        }).get();
        if (ids.length > 0) {
            $.ajax({
                url: '/admin/mensagens/markUnreadSelected',
                method: 'POST',
                data: { ids: ids },
                success: function (response) {
                    location.reload();
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('Ocorreu um erro ao tentar marcar as mensagens como não lidas.');
                }
            });
        }
    });

    const deleteModal = $('#confirmDeleteModal');
    const confirmDelete = $('#confirmDeleteButton');
    let pendingDeletion;

    const showDeleteModal = (trigger, request, count, message) => {
        pendingDeletion = { request, count };
        $('#delete-message').text(message);
        deleteModal.modal('show', trigger);
    };

    $('#delete-selected').on('click', function () {
        const ids = rowCheckboxes.filter(':checked').map(function () {
            return $(this).data('id');
        }).get();
        if (!ids.length) return;

        const message = ids.length === 1
            ? 'Tem certeza de que deseja excluir a mensagem selecionada?'
            : "Tem certeza de que deseja excluir as " + ids.length + " mensagens selecionadas?";
        showDeleteModal(this, {
            url: '{{ route('mensagens.deleteSelected') }}',
            method: 'POST',
            data: { _method: 'DELETE', ids },
        }, ids.length, message);
    });

    $('body').on('click', '.btn-delete', function (event) {
        event.preventDefault();
        showDeleteModal(this, { url: $(this).data('url'), method: 'DELETE' }, 1,
            'Tem certeza de que deseja excluir esta mensagem?');
    });

    confirmDelete.on('click', function () {
        if (!pendingDeletion) return;
        const { request, count } = pendingDeletion;
        confirmDelete.prop('disabled', true);
        $.ajax(request)
            .done(() => reloadAfterDeletion(count))
            .fail((xhr) => {
                console.log(xhr.responseText);
                alert('Ocorreu um erro ao tentar excluir mensagens.');
            })
            .always(() => confirmDelete.prop('disabled', false));
    });

    deleteModal.on('hidden.bs.modal', () => { pendingDeletion = undefined; });

    $('body').on('click', '.btn-mark-read', function (e) {
        e.preventDefault();
        var url = $(this).data('url');
        $.ajax({
            url: url,
            method: 'POST',
            success: function (response) {
                location.reload();
            },
            error: function (xhr) {
                console.log(xhr.responseText);
                alert('Ocorreu um erro ao tentar marcar a mensagem como lida.');
            }
        });
    });

    $('body').on('click', '.btn-mark-unread', function (e) {
        e.preventDefault();
        var url = $(this).data('url');
        $.ajax({
            url: url,
            method: 'POST',
            success: function (response) {
                location.reload();
            },
            error: function (xhr) {
                console.log(xhr.responseText);
                alert('Ocorreu um erro ao tentar marcar a mensagem como não lida.');
            }
        });
    });

});
</script>
@endsection
