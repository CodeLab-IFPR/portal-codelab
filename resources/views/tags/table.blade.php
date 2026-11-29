<table class="table admin-ui-table" id="tags-table" style="min-width: 0;">
    <thead>
        <tr>
            <th scope="col">Tag</th>
            <th scope="col" class="admin-ui-actions-cell">Ações</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($tags as $tag)
            <tr>
                <td><p class="admin-ui-media-title mb-0 text-break">{{ $tag->name }}</p></td>
                <td class="admin-ui-actions-cell">
                    <div class="dropdown">
                            <button class="admin-ui-dropdown-toggle" type="button" id="row-actions-{{ $tag->id }}"
                            data-bs-toggle="dropdown" aria-expanded="false" aria-label="Ações">
                            <i class="bi bi-sliders2" aria-hidden="true"></i>
                            </button>
                        <ul class="dropdown-menu dropdown-menu-end admin-ui-actions-menu" aria-labelledby="row-actions-{{ $tag->id }}">
                            <li>
                            <a class="dropdown-item d-flex align-items-center" href="{{ route('tags.edit', $tag->id) }}">
                                <i class="bi bi-pencil-square admin-ui-action-icon-primary me-2" aria-hidden="true"></i> Editar
                            </a>
                            </li>
                            <li>
                            <button type="button" class="dropdown-item d-flex align-items-center btn-delete" data-url="{{ route('tags.destroy', $tag->id) }}"
                                data-name="{{ $tag->name }}">
                                <i class="bi bi-trash admin-ui-action-icon-danger me-2" aria-hidden="true"></i> Excluir
                            </button>
                            </li>
                        </ul>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="2" class="admin-ui-table-empty">{{ filled(request('search')) ? 'Nenhum resultado encontrado.' : 'Não há tags cadastradas.' }}</td>
            </tr>
        @endforelse
    </tbody>
</table>
