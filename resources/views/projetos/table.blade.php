@php
    $canEditProject = auth()->user()->can('Editar Projeto');
    $canDeleteProject = auth()->user()->can('Deletar Projeto');
    $canManageProjects = $canEditProject || $canDeleteProject;
@endphp

<table class="table admin-ui-table" id="projetos-table" style="min-width: 0;">
    <thead>
        <tr>
            <th scope="col">Nome</th>
            <th scope="col">Descrição</th>
            <th scope="col" style="min-width: 7.5rem;">Status</th>
            <th scope="col">Tags</th>
            @if ($canManageProjects)
                <th scope="col" class="admin-ui-actions-cell">Ações</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @forelse ($projetos as $projeto)
            @php
                $description = $projeto->descricao ?? 'Sem descrição';
                $preview = mb_strlen($description) > 100 ? rtrim(mb_substr($description, 0, 100)).'...' : $description;
            @endphp
            <tr>
                <td><p class="admin-ui-media-title mb-0 text-break">{{ $projeto->nome }}</p></td>
                <td class="text-break">
                    @if ($canEditProject)
                        <a href="{{ route('projetos.edit', $projeto) }}" class="admin-ui-link">{{ $preview }}</a>
                    @else
                        {{ $preview }}
                    @endif
                </td>
                <td>
                    <span class="admin-ui-badge text-nowrap {{ $projeto->status === 'concluido' ? 'admin-ui-badge-success' : 'text-bg-warning' }}">
                        {{ $projeto->status === 'concluido' ? 'Concluído' : 'Em aberto' }}
                    </span>
                </td>
                <td>
                    <div class="admin-ui-role-list">
                        @forelse ($projeto->tags as $tag)
                            <span class="admin-ui-badge admin-ui-badge-neutral bg-body-secondary text-break text-wrap">{{ $tag->name }}</span>
                        @empty
                            <span class="admin-ui-meta">Sem tags</span>
                        @endforelse
                    </div>
                </td>
                @if ($canManageProjects)
                    <td class="admin-ui-actions-cell">
                        <div class="dropdown">
                            <button class="admin-ui-dropdown-toggle" type="button" id="row-actions-{{ $projeto->id }}"
                                data-bs-toggle="dropdown" aria-expanded="false" aria-label="Ações">
                                <i class="bi bi-sliders2" aria-hidden="true"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end admin-ui-actions-menu" aria-labelledby="row-actions-{{ $projeto->id }}">
                                @if ($canEditProject)
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center" href="{{ route('projetos.edit', $projeto->id) }}">
                                            <i class="bi bi-pencil-square admin-ui-action-icon-primary me-2" aria-hidden="true"></i> Editar
                                        </a>
                                    </li>
                                @endif
                                @if ($canDeleteProject)
                                    <li>
                                        <button type="button" class="dropdown-item d-flex align-items-center btn-delete" data-url="{{ route('projetos.destroy', $projeto->id) }}"
                                            data-nome="{{ $projeto->nome }}" data-descricao="{{ $canEditProject ? $description : $preview }}">
                                            <i class="bi bi-trash admin-ui-action-icon-danger me-2" aria-hidden="true"></i> Excluir
                                        </button>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </td>
                @endif
            </tr>
        @empty
            <tr>
                <td colspan="{{ $canManageProjects ? 5 : 4 }}" class="admin-ui-table-empty">{{ filled(request('search')) ? 'Nenhum resultado encontrado.' : 'Não há projetos cadastrados.' }}</td>
            </tr>
        @endforelse
    </tbody>
</table>
