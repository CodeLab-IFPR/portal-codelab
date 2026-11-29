@php($canManageServices = auth()->user()->canAny(['Editar Serviço', 'Deletar Serviço']))

<table class="table admin-ui-table" id="servicos-table" style="min-width: 0;">
    <thead>
        <tr>
            <th scope="col">Descrição</th>
            @if ($canManageServices)
                <th scope="col" class="admin-ui-actions-cell">Ações</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @forelse ($servicos as $servico)
            <tr>
                <td><p class="admin-ui-media-title mb-0 text-break">{{ $servico->descricao ?? 'Sem descrição' }}</p></td>
                @if ($canManageServices)
                    <td class="admin-ui-actions-cell">
                        <div class="dropdown">
                            <button class="admin-ui-dropdown-toggle" type="button" id="row-actions-{{ $servico->id }}"
                                data-bs-toggle="dropdown" aria-expanded="false" aria-label="Ações">
                                <i class="bi bi-sliders2" aria-hidden="true"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end admin-ui-actions-menu" aria-labelledby="row-actions-{{ $servico->id }}">
                                @can('Editar Serviço')
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center" href="{{ route('servicos.edit', $servico->id) }}">
                                            <i class="bi bi-pencil-square admin-ui-action-icon-primary me-2" aria-hidden="true"></i> Editar
                                        </a>
                                    </li>
                                @endcan
                                @can('Deletar Serviço')
                                    <li>
                                        <button type="button" class="dropdown-item d-flex align-items-center btn-delete" data-url="{{ route('servicos.destroy', $servico->id) }}"
                                            data-descricao="{{ $servico->descricao }}">
                                            <i class="bi bi-trash admin-ui-action-icon-danger me-2" aria-hidden="true"></i> Excluir
                                        </button>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </td>
                @endif
            </tr>
        @empty
            <tr>
                <td colspan="{{ $canManageServices ? 2 : 1 }}" class="admin-ui-table-empty">{{ filled(request('search')) ? 'Nenhum resultado encontrado.' : 'Não há serviços cadastrados.' }}</td>
            </tr>
        @endforelse
    </tbody>
</table>
