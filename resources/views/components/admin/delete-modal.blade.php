@props(['id' => 'confirmDeleteModal', 'submitForm' => false])

<div class="modal fade admin-ui-delete-modal" id="{{ $id }}" tabindex="-1"
    aria-labelledby="{{ $id }}-title" aria-describedby="{{ $id }}-body" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <span class="admin-ui-delete-modal-icon" aria-hidden="true"><i class="bi bi-trash"></i></span>
                <h2 class="modal-title" id="{{ $id }}-title">Confirmar exclusão</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body" id="{{ $id }}-body">
                {{ $slot }}
            </div>
            <div class="modal-footer">
                <button type="button" class="admin-ui-btn admin-ui-btn-secondary" data-bs-dismiss="modal" data-delete-cancel>Cancelar</button>
                @if ($submitForm)
                    <form method="POST" id="{{ $id }}-form" data-delete-form hidden>
                        @csrf
                        @method('DELETE')
                    </form>
                    <button type="submit" form="{{ $id }}-form" class="admin-ui-btn admin-ui-delete-modal-confirm">Excluir</button>
                @else
                    <button type="button" id="confirmDeleteButton" class="admin-ui-btn admin-ui-delete-modal-confirm">Excluir</button>
                @endif
            </div>
        </div>
    </div>
</div>
