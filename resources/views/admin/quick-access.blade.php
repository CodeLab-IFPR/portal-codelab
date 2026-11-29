@php
    use App\Models\QuickAccessMenu;

    $availableShortcuts = QuickAccessMenu::availableItems($user);
    $savedShortcuts = QuickAccessMenu::find($user->getKey())?->items ?? QuickAccessMenu::DEFAULT_ITEMS;
    $selectedShortcuts = array_values(array_intersect($savedShortcuts, array_keys($availableShortcuts)));
@endphp

<section class="admin-ui-card admin-ui-card-form" aria-labelledby="quick-access-title">
    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
        <h2 class="admin-ui-card-title mb-0" id="quick-access-title">Acesso rápido</h2>
        <button type="button" class="admin-ui-btn admin-ui-btn-secondary"
            id="quick-access-edit" data-bs-toggle="modal" data-bs-target="#quick-access-modal"
            aria-label="Editar atalhos" title="Editar atalhos">
            <i class="bi bi-pencil" aria-hidden="true"></i>
        </button>
    </div>
    <p class="visually-hidden" id="quick-access-reorder">Use as setas para cima e para baixo para mover este atalho.</p>
    <ul class="list-unstyled d-grid gap-2 mb-0" id="quick-access-items"></ul>
    <p class="admin-ui-helper" id="quick-access-empty" hidden>Nenhum atalho selecionado.</p>
    <p class="admin-ui-helper mt-2" id="quick-access-status" role="status" hidden></p>
</section>

<template id="quick-access-item">
    <li class="position-relative">
        <a class="admin-ui-btn admin-ui-btn-secondary admin-ui-home-shortcut w-100" draggable="false">
            <span></span>
        </a>
        <button type="button" class="btn admin-ui-quick-access-grip" aria-describedby="quick-access-reorder">
            <i class="bi bi-grip-vertical" aria-hidden="true"></i>
        </button>
    </li>
</template>

<div class="modal fade admin-ui-filter-modal" id="quick-access-modal" tabindex="-1"
    aria-labelledby="quick-access-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form class="modal-content" id="quick-access-form" action="{{ route('admin.quick-access.update') }}">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title" id="quick-access-modal-title">Editar atalhos</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                @foreach ($availableShortcuts as $id => $shortcut)
                    <div class="form-check py-1">
                        <input class="form-check-input" type="checkbox" id="quick-access-{{ $id }}"
                            name="items[]" value="{{ $id }}" @checked(in_array($id, $selectedShortcuts, true))>
                        <label class="form-check-label" for="quick-access-{{ $id }}">{{ $shortcut['label'] }}</label>
                    </div>
                @endforeach
                <p class="admin-ui-error mt-2" id="quick-access-error" role="alert" hidden></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="admin-ui-btn admin-ui-btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="admin-ui-btn admin-ui-btn-primary">Salvar</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const catalog = {{ Illuminate\Support\Js::from($availableShortcuts) }};
        let items = {{ Illuminate\Support\Js::from($selectedShortcuts) }};
        const edit = document.getElementById('quick-access-edit');
        const modal = document.getElementById('quick-access-modal');
        // Keep Bootstrap's fixed modal outside the dashboard columns.
        document.body.append(modal);
        const form = document.getElementById('quick-access-form');
        const list = document.getElementById('quick-access-items');
        const template = document.getElementById('quick-access-item');
        const status = document.getElementById('quick-access-status');
        const error = document.getElementById('quick-access-error');
        const checkboxes = [...form.querySelectorAll('input[type="checkbox"]')];
        const save = form.querySelector('button[type="submit"]');
        let saving = false;
        let drag;

        const showMessage = (element, message) => {
            element.textContent = message;
            element.hidden = !message;
        };
        const render = () => {
            list.replaceChildren(...items.map(id => {
                const item = catalog[id];
                const row = template.content.firstElementChild.cloneNode(true);
                const link = row.querySelector('a');
                const grip = row.querySelector('button');
                row.dataset.shortcut = id;
                link.href = item.url;
                link.querySelector('span').textContent = item.label;
                grip.setAttribute('aria-label', `Mover ${item.label}`);
                grip.classList.toggle('d-none', items.length < 2);
                link.classList.toggle('admin-ui-quick-access-sortable', items.length > 1);
                return row;
            }));
            document.getElementById('quick-access-empty').hidden = items.length > 0;
        };

        async function persist(nextItems, feedback) {
            if (saving) return false;
            if (JSON.stringify(nextItems) === JSON.stringify(items)) return true;

            saving = true;
            save.disabled = edit.disabled = true;
            showMessage(feedback, '');

            try {
                const response = await fetch(form.action, {
                    method: 'PUT',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': form.elements._token.value,
                    },
                    body: JSON.stringify({ items: nextItems }),
                });
                if (!response.ok) throw new Error('Falha ao salvar os atalhos.');
                items = (await response.json()).items;
                return true;
            } catch {
                showMessage(feedback, 'Não foi possível salvar os atalhos. Tente novamente.');
                return false;
            } finally {
                saving = false;
                save.disabled = edit.disabled = false;
            }
        }

        modal.addEventListener('show.bs.modal', () => {
            checkboxes.forEach(checkbox => { checkbox.checked = items.includes(checkbox.value); });
            showMessage(error, '');
        });
        modal.addEventListener('hide.bs.modal', event => {
            if (saving) event.preventDefault();
        });
        form.addEventListener('submit', async event => {
            event.preventDefault();
            const checked = checkboxes.filter(checkbox => checkbox.checked).map(checkbox => checkbox.value);
            const nextItems = [...items.filter(id => checked.includes(id)), ...checked.filter(id => !items.includes(id))];
            if (await persist(nextItems, error)) {
                render();
                showMessage(status, '');
                bootstrap.Modal.getInstance(modal).hide();
            }
        });

        const saveOrder = async () => {
            const nextItems = [...list.children].map(row => row.dataset.shortcut);
            const changed = nextItems.some((id, index) => id !== items[index]);
            if (!changed) return;
            if (!(await persist(nextItems, status))) {
                render();
            }
        };

        list.addEventListener('pointerdown', event => {
            if (saving || items.length < 2 || !event.isPrimary || event.button !== 0) return;
            const row = event.target.closest('[data-shortcut]');
            if (!row || (event.pointerType === 'touch' && !event.target.closest('button'))) return;
            drag = { row, pointerId: event.pointerId, x: event.clientX, y: event.clientY, active: false };
        });
        window.addEventListener('pointermove', event => {
            if (!drag || event.pointerId !== drag.pointerId) return;
            if (!drag.active) {
                if (Math.hypot(event.clientX - drag.x, event.clientY - drag.y) < 5) return;
                drag.active = true;
                drag.row.classList.add('is-dragging');
            }

            const nextRow = [...list.children].find(row => {
                const bounds = row.getBoundingClientRect();
                return row !== drag.row && event.clientY < bounds.top + bounds.height / 2;
            });
            if (drag.row.nextElementSibling !== (nextRow ?? null)) {
                list.insertBefore(drag.row, nextRow ?? null);
            }
        });
        window.addEventListener('pointerup', event => {
            if (!drag || event.pointerId !== drag.pointerId) return;
            const { active, row } = drag;
            drag = null;
            if (!active) return;

            // A pointer drag starting on a link must not follow it on release.
            const cancelClick = click => click.preventDefault();
            row.addEventListener('click', cancelClick, { once: true, capture: true });
            setTimeout(() => row.removeEventListener('click', cancelClick, true), 0);
            row.classList.remove('is-dragging');
            saveOrder();
        });
        window.addEventListener('pointercancel', event => {
            if (!drag || event.pointerId !== drag.pointerId) return;
            if (drag.active) render();
            drag = null;
        });
        list.addEventListener('keydown', async event => {
            const grip = event.target.closest('button');
            if (!grip || saving || !['ArrowUp', 'ArrowDown'].includes(event.key)) return;
            event.preventDefault();
            const row = grip.closest('[data-shortcut]');
            const next = event.key === 'ArrowUp' ? row.previousElementSibling : row.nextElementSibling;
            if (!next) return;

            const id = row.dataset.shortcut;
            list.insertBefore(row, event.key === 'ArrowUp' ? next : next.nextElementSibling);
            list.querySelector(`[data-shortcut="${id}"] button`).focus();
            await saveOrder();
            list.querySelector(`[data-shortcut="${id}"] button`).focus();
        });

        render();
    });
</script>
