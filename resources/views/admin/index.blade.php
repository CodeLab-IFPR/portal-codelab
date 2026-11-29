@extends('layouts.admin')

@section('title', 'Home')

@section('content')
@php
    $user = auth()->user();
    $projectCounts = \App\Models\Projeto::query()
        ->selectRaw('status, COUNT(*) as total')
        ->groupBy('status')
        ->pluck('total', 'status');
    $totalProjects = $projectCounts->sum();
    $completedProjects = $projectCounts->get('concluido', 0);
    $activeMembers = \App\Models\User::query()->where('ativo', true)->count();

    $isAdmin = $user->hasRole('Admin');
    $canViewEntries = $user->can('Visualizar Lançamento');
    $entriesByService = $canViewEntries
        ? \App\Models\LancamentoServico::query()
            ->join('servicos', 'servicos.id', '=', 'lancamento_servicos.servico_id')
            ->when(!$isAdmin, fn ($query) => $query->where('lancamento_servicos.user_id', $user->id))
            ->select('servicos.descricao as label')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('servicos.id', 'servicos.descricao')
            ->orderByDesc('total')
            ->orderBy('servicos.id')
            ->get()
        : collect();
    $totalEntries = \App\Models\LancamentoServico::count();
    $chartEntriesTotal = $entriesByService->sum('total');
    $serviceColors = ['#21457b', '#3b82f6', '#14b86e', '#8159c7', '#d18b25', '#1595a6', '#cc5779', '#637997'];

    $metrics = [
        ['icon' => 'bi-folder2-open', 'total' => $totalProjects, 'label' => 'Projetos'],
        ['icon' => 'bi-people', 'total' => $activeMembers, 'label' => 'Membros ativos'],
        ['icon' => 'bi-rocket-takeoff', 'total' => $totalEntries, 'label' => 'Lançamentos'],
    ];
    $charts = [
        [
            'id' => 'project-status', 'type' => 'pie', 'title' => 'Projetos por status',
            'total' => $totalProjects, 'empty' => 'Nenhum projeto cadastrado.',
            'series' => [
                ['label' => 'Em andamento', 'total' => $totalProjects - $completedProjects, 'color' => '#3b82f6'],
                ['label' => 'Finalizados', 'total' => $completedProjects, 'color' => '#14b86e'],
            ],
        ],
        [
            'id' => 'entries-by-service', 'type' => 'donut',
            'title' => $isAdmin ? 'Lançamentos por serviço' : 'Meus lançamentos por serviço',
            'total' => $chartEntriesTotal, 'empty' => $canViewEntries ? 'Nenhum lançamento registrado.' : 'Sem acesso aos lançamentos.',
            'series' => $entriesByService->map(fn ($service, $index) => [
                'label' => $service->label,
                'total' => $service->total,
                'color' => $serviceColors[$index % count($serviceColors)],
            ])->all(),
        ],
    ];
@endphp

<div class="admin-ui-page admin-ui-page-fluid">
    <div class="row g-3 mb-4">
        @foreach ($metrics as $metric)
            <div class="{{ $loop->last ? 'col-12' : 'col-6' }} col-md-4">
                <div class="admin-ui-card admin-ui-card-form admin-ui-home-kpi h-100 d-flex align-items-center">
                    <span class="admin-ui-home-icon" aria-hidden="true"><i class="bi {{ $metric['icon'] }}"></i></span>
                    <div>
                        <strong class="admin-ui-home-metric">{{ isset($metric['total']) ? number_format($metric['total'], 0, ',', '.') : '—' }}</strong>
                        <span class="admin-ui-helper">{{ $metric['label'] }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3 align-items-start">
        @foreach ($charts as $chart)
            <div class="col-md-6 d-grid gap-3">
                @if ($chart['id'] === 'project-status')
                    @include('admin.quick-access')
                @endif

                <section class="admin-ui-card admin-ui-card-form" aria-labelledby="{{ $chart['id'] }}-title">
                    <h2 class="admin-ui-card-title" id="{{ $chart['id'] }}-title">{{ $chart['title'] }}</h2>
                    @if ($chart['total'])
                        <div @class(['admin-ui-home-chart-with-legend' => $chart['type'] === 'pie'])>
                            <div class="admin-ui-home-chart mx-auto" id="{{ $chart['id'] }}" aria-hidden="true"></div>
                            <ul class="list-unstyled mb-0">
                                @foreach ($chart['series'] as $item)
                                    <li class="d-flex align-items-start gap-2 py-2 border-bottom">
                                        <span class="admin-ui-home-swatch" style="background-color: {{ $item['color'] }}" aria-hidden="true"></span>
                                        <span class="text-break">{{ $item['label'] }}</span>
                                        <strong class="ms-auto text-nowrap">{{ number_format($item['total'], 0, ',', '.') }}</strong>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @else
                        <p class="admin-ui-helper">{{ $chart['empty'] }}</p>
                    @endif
                </section>
            </div>
        @endforeach
    </div>
</div>

@if ($totalProjects || $chartEntriesTotal)
    <script defer src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
        integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8=" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (!window.ApexCharts) return;

            const charts = {{ Illuminate\Support\Js::from($charts) }};
            const number = new Intl.NumberFormat('pt-BR');
            const percent = new Intl.NumberFormat('pt-BR', { style: 'percent', maximumFractionDigits: 0 });
            const labelText = document.createElement('span');
            charts.forEach(({ id, type, total, series }) => {
                const target = document.getElementById(id);
                if (!target) return;

                const chart = new ApexCharts(target, {
                    chart: {
                        type,
                        height: 224,
                        fontFamily: getComputedStyle(target).fontFamily,
                        toolbar: { show: false },
                    },
                    series: series.map(item => Number(item.total)),
                    labels: series.map(item => {
                        // ApexCharts renders tooltip labels as HTML.
                        labelText.textContent = item.label;
                        return labelText.innerHTML;
                    }),
                    colors: series.map(item => item.color),
                    legend: { show: false },
                    dataLabels: { enabled: false },
                    tooltip: {
                        y: { formatter: value => `${number.format(value)} (${percent.format(value / total)})` },
                    },
                    stroke: { width: 2, colors: ['#fff'] },
                    plotOptions: { pie: { expandOnClick: false } },
                });
                chart.render();
            });
        });
    </script>
@endif
@endsection

