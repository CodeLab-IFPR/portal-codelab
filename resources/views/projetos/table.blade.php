<table class="table admin-ui-table" id="projetos-table" style="min-width: 0;">
    <thead>
        <tr>
            <th scope="col">Nome</th>
            <th scope="col">Descrição</th>
            <th scope="col">Status</th>
            <th scope="col">Tags</th>
            <th scope="col" class="admin-ui-actions-cell">Ações</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($projetos as $projeto)
            <tr>
                <td><p class="admin-ui-media-title mb-0 text-break">{{ $projeto->nome }}</p></td>
                <td class="text-break">
                    @if (\Illuminate\Support\Str::length($projeto->descricao ?? '') > 80)
                        <details>
                            <summary class="admin-ui-link d-flex align-items-start gap-2">
                                <i class="bi bi-chevron-expand" aria-hidden="true"></i>
                                <span style="display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; overflow: hidden;">
                                    {{ \Illuminate\Support\Str::limit($projeto->descricao, 80) }}
                                </span>
                            </summary>
                            <div class="mt-2">{{ $projeto->descricao }}</div>
                        </details>
                    @else
                        {{ $projeto->descricao ?? 'Sem descrição' }}
                    @endif
                </td>
                <td>
                    <span class="admin-ui-badge {{ $projeto->status === 'concluido' ? 'admin-ui-badge-success' : 'text-bg-warning' }}">
                        {{ $projeto->status === 'concluido' ? 'Concluído' : 'Em aberto' }}
                    </span>
                </td>
                <td>
                    <div class="admin-ui-role-list">
                        @forelse ($projeto->tags as $tag)
                            <span class="admin-ui-badge admin-ui-badge-primary text-break text-wrap">{{ $tag->name }}</span>
                        @empty
                            <span class="admin-ui-meta">Sem tags</span>
                        @endforelse
                    </div>
                </td>
                <td class="admin-ui-actions-cell">
                    <div class="dropdown">
                            <button class="admin-ui-dropdown-toggle" type="button" id="row-actions-{{ $projeto->id }}"
                            data-bs-toggle="dropdown" aria-expanded="false" aria-label="Ações">
                            <i class="bi bi-sliders2" aria-hidden="true"></i>
                            </button>
                        <ul class="dropdown-menu dropdown-menu-end admin-ui-actions-menu" aria-labelledby="row-actions-{{ $projeto->id }}">
                        @can('Editar Projeto')
                            <li>
                                <a class="dropdown-item d-flex align-items-center" href="{{ route('projetos.edit', $projeto->id) }}">
                                    <i class="bi bi-pencil-square admin-ui-action-icon-primary me-2" aria-hidden="true"></i> Editar
                                </a>
                            </li>
                        @endcan
                        @can('Deletar Projeto')
                            <li>
                                <button type="button" class="dropdown-item d-flex align-items-center btn-delete" data-url="{{ route('projetos.destroy', $projeto->id) }}"
                                    data-nome="{{ $projeto->nome }}" data-descricao="{{ $projeto->descricao }}">
                                    <i class="bi bi-trash admin-ui-action-icon-danger me-2" aria-hidden="true"></i> Excluir
                                </button>
                            </li>
                        @endcan
                        </ul>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="admin-ui-table-empty">{{ filled(request('search')) ? 'Nenhum resultado encontrado.' : 'Não há projetos cadastrados.' }}</td>
            </tr>
        @endforelse
    </tbody>
</table>
