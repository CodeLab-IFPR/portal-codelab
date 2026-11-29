
@php
    $isAdmin = auth()->user()->hasRole('Admin');
    $canSelect = auth()->user()->can('Criar Certificado');
    $canSeeCertificate = auth()->user()->can('Visualizar Certificado');
    $showSelection = $isAdmin || $canSelect;
    $showCertificate = $isAdmin || $canSeeCertificate;
    $totalHoras = isset($horasTotais) ? $horasTotais['total'] : $lancamentos->sum('horas_trabalhadas');
    $horasGeradas = isset($horasTotais) ? $horasTotais['geradas'] : $lancamentos->where('certificado_gerado', true)->sum('horas_trabalhadas');
    $horasPendentes = isset($horasTotais) ? $horasTotais['pendentes'] : $totalHoras - $horasGeradas;
@endphp

<section class="mb-4" aria-labelledby="contador-horas-title">
    <h2 id="contador-horas-title" class="visually-hidden">Contador de horas</h2>
    <dl class="admin-ui-lancamentos-metrics mb-0">
        <div class="admin-ui-card">
            <dt>Total</dt>
            <dd>{{ $totalHoras }}h</dd>
        </div>
        <div class="admin-ui-card">
            <dt>Certificadas</dt>
            <dd>{{ $horasGeradas }}h</dd>
        </div>
        <div class="admin-ui-card">
            <dt>Pendentes</dt>
            <dd>{{ $horasPendentes }}h</dd>
        </div>
    </dl>
</section>

<div class="admin-ui-table-card admin-ui-card" role="region" aria-label="Lançamentos" tabindex="0">
    <table class="table admin-ui-table admin-ui-lancamentos-table">
        <thead>
            <tr>
                @if ($showSelection)
                    <th scope="col" class="align-middle">
                        @if ($isAdmin)
                            <input type="checkbox" class="form-check-input mt-0 align-middle" id="select-all" aria-label="Selecionar todos">
                        @else
                            <span class="visually-hidden">Seleção</span>
                        @endif
                    </th>
                @endif
                <th scope="col">Projeto</th>
                <th scope="col">Serviço</th>
                <th scope="col">Nome</th>
                <th scope="col">Descrição</th>
                <th scope="col">Horas</th>
                @if ($showCertificate)
                    <th scope="col">Certificado</th>
                @endif
                <th scope="col">Link</th>
                <th scope="col" class="admin-ui-actions-cell">Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($lancamentos as $lancamento)
                <tr>
                    @if ($showSelection)
                        <td>
                            @if ($canSelect)
                                <input type="checkbox" class="form-check-input" name="lancamentos[]" value="{{ $lancamento->id }}"
                                    @checked($lancamento->certificado_gerado) @disabled($lancamento->certificado_gerado) aria-label="Selecionar lançamento">
                            @endif
                        </td>
                    @endif
                    <td>{{ $lancamento->projeto->nome }}</td>
                    <td>{{ $lancamento->servico->descricao }}</td>
                    <td>{{ $lancamento->user->name }}</td>
                    <td>
                        <div class="text-break">
                            @if ($lancamento->descricao)
                                {{ $lancamento->descricao }}
                            @else
                                <em>Sem descrição</em>
                            @endif
                        </div>
                        <small class="text-muted d-block mt-1"><strong>Período:</strong>
                            {{ \Carbon\Carbon::parse($lancamento->data_inicio)->format('d/m/Y') }} a {{ \Carbon\Carbon::parse($lancamento->data_final)->format('d/m/Y') }}
                        </small>
                    </td>
                    <td>{{ $lancamento->horas_trabalhadas }}</td>
                    @if ($showCertificate)
                        <td>
                            @if ($canSeeCertificate)
                                <span class="admin-ui-badge {{ $lancamento->certificado_gerado ? 'admin-ui-badge-success' : 'text-bg-warning' }}">
                                    {{ $lancamento->certificado_gerado ? 'Gerado' : 'Pendente' }}
                                </span>
                            @endif
                        </td>
                    @endif
                    <td>
                        <a href="{{ $lancamento->link }}" target="_blank" rel="noopener"
                            class="admin-ui-btn admin-ui-btn-primary admin-ui-lancamento-link"
                            aria-label="Abrir link em nova aba" title="Abrir link em nova aba">
                            <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                        </a>
                    </td>
                    <td class="admin-ui-actions-cell">
                        <div class="dropdown">
                            <button class="admin-ui-dropdown-toggle" type="button" id="lancamento-actions-{{ $lancamento->id }}"
                                data-bs-toggle="dropdown" aria-expanded="false" aria-label="Ações">
                                <i class="bi bi-sliders2" aria-hidden="true"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end admin-ui-actions-menu" aria-labelledby="lancamento-actions-{{ $lancamento->id }}">
                                @can('Editar Lançamento')
                                    <li><a class="dropdown-item d-flex align-items-center" href="{{ route('lancamentos.edit', $lancamento) }}">
                                        <i class="bi bi-pencil-square admin-ui-action-icon-primary me-2" aria-hidden="true"></i> Editar
                                    </a></li>
                                @endcan
                                @can('Deletar Lançamento')
                                    <li><button type="button" class="dropdown-item d-flex align-items-center btn-delete"
                                        data-url="{{ route('lancamentos.destroy', $lancamento) }}"
                                        data-projeto="{{ $lancamento->projeto->nome }}"
                                        data-servico="{{ $lancamento->servico->descricao }}"
                                        data-nome="{{ $lancamento->user->name }}">
                                        <i class="bi bi-trash admin-ui-action-icon-danger me-2" aria-hidden="true"></i> Deletar
                                    </button></li>
                                @endcan
                            </ul>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ 7 + (int) $showSelection + (int) $showCertificate }}" class="admin-ui-table-empty">Nenhum lançamento encontrado</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
