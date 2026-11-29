@extends('layouts.admin')

@section('title', 'Lançamentos')

@section('breadcrumb')
    <x-admin.breadcrumb :items="[
        ['label' => 'Início', 'url' => route('admin')],
        ['label' => 'Lançamentos'],
    ]" />
@endsection

@section('content')
<div class="admin-ui-page admin-ui-page-fluid">
    <div class="admin-ui-intro">
        <div class="admin-ui-intro-copy">
            <h1 class="admin-ui-title">Lançamentos</h1>
        </div>
        @can('Criar Lançamento')
            <a href="{{ route('lancamentos.create') }}" class="admin-ui-btn admin-ui-btn-primary" aria-label="Novo lançamento">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                <span class="admin-ui-mobile-hide">Novo lançamento</span>
            </a>
        @endcan
    </div>

    <hr class="admin-ui-divider">

    @if(session('success'))
        <div id="alert" class="alert alert-success alert-dismissible fade show" role="alert">
            <div class="alert-content">
                <strong>{{ session('success') }}</strong>
            </div>
            <div class="progress-bar-container">
                <div id="progress-bar" class="progress-bar"></div>
            </div>
        </div>
    @endif

    @if (auth()->user()->can('Criar Projeto') || request()->hasAny(['user_id', 'data_inicio', 'data_fim', 'certificado_status']))
        <div class="d-flex flex-wrap gap-2 mb-3">
            @can('Criar Projeto')
                <button type="button" class="admin-ui-btn admin-ui-btn-secondary" data-bs-toggle="modal" data-bs-target="#filtrosModal">
                    <i class="bi bi-funnel" aria-hidden="true"></i> Filtros
                </button>
            @endcan
            @if (request()->hasAny(['user_id', 'data_inicio', 'data_fim', 'certificado_status']))
                <a href="{{ route('lancamentos.index') }}" class="admin-ui-btn admin-ui-btn-secondary">
                    <i class="bi bi-x-lg" aria-hidden="true"></i> Limpar filtros
                </a>
            @endif
        </div>
    @endif

    <form method="POST" action="{{ route('lancamentos.generateCertificates') }}">
        @csrf
        <div id="lancamentos-table-container">
            @include('lancamentos.table', ['lancamentos' => $lancamentos])
        </div>
        <div id="lancamentos-pagination-container">
            <x-admin.paginator :paginator="$lancamentos" />
        </div>
        @hasrole('Admin')
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">
            <div>
                <button type="submit" class="admin-ui-btn admin-ui-btn-primary">Gerar certificados</button>
            </div>
            <label class="admin-ui-switch" for="paginationSwitch">
                Paginação
                <input type="checkbox" role="switch" id="paginationSwitch"
                    @checked(request('page_size') != 10000) onchange="togglePagination(this)">
            </label>
        </div>
        @endhasrole
    </form>
</div>

@can('Criar Projeto')
<div class="modal fade admin-ui-filter-modal" id="filtrosModal" tabindex="-1" aria-labelledby="filtrosModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form class="modal-content" method="GET" action="{{ route('lancamentos.index') }}" id="filtros-form">
            <div class="modal-header">
                <span class="admin-ui-filter-modal-icon" aria-hidden="true"><i class="bi bi-funnel"></i></span>
                <h2 class="modal-title" id="filtrosModalLabel">Filtros de Lançamentos</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <div class="admin-ui-grid admin-ui-grid-2 admin-ui-lancamento-fields">
                    <div class="admin-ui-field">
                        <label for="user_id" class="admin-ui-label">
                            Aluno
                        </label>
                        <select name="user_id" id="user_id" class="form-select admin-ui-input" data-lancamento-select>
                            <option value="">Todos os alunos</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="admin-ui-field">
                        <label for="certificado_status" class="admin-ui-label">
                            Status do Certificado
                        </label>
                        <select name="certificado_status" id="certificado_status" class="form-select admin-ui-input" data-lancamento-select>
                            <option value="">Todos</option>
                            <option value="1" {{ request('certificado_status') === '1' ? 'selected' : '' }}>Gerado</option>
                            <option value="0" {{ request('certificado_status') === '0' ? 'selected' : '' }}>Pendente</option>
                        </select>
                    </div>

                    <div class="admin-ui-field">
                        <label for="data_inicio" class="admin-ui-label">
                            Data de início
                        </label>
                        <input type="date" name="data_inicio" id="data_inicio" class="admin-ui-input" data-admin-date
                               value="{{ request('data_inicio') }}">
                    </div>

                    <div class="admin-ui-field">
                        <label for="data_fim" class="admin-ui-label">
                            Data final
                        </label>
                        <input type="date" name="data_fim" id="data_fim" class="admin-ui-input" data-admin-date data-admin-date-start="data_inicio"
                               value="{{ request('data_fim') }}">
                    </div>
                </div>
                <input type="hidden" name="order" value="{{ request('order', 'created_at') }}">
                <input type="hidden" name="direction" value="{{ request('direction', 'desc') }}">
            </div>
            <div class="modal-footer">
                <button type="button" class="admin-ui-btn admin-ui-btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a href="{{ route('lancamentos.index') }}" class="admin-ui-btn admin-ui-btn-secondary">Limpar filtros</a>
                <button type="submit" class="admin-ui-btn admin-ui-btn-primary" form="filtros-form">
                    <i class="bi bi-funnel" aria-hidden="true"></i> Aplicar filtros
                </button>
            </div>
        </form>
    </div>
</div>
@include('lancamentos.select-script')
<x-admin.date-picker />
@endcan

<!-- Modal de Confirmação de Exclusão -->
<x-admin.delete-modal>
        <p>Tem certeza de que deseja excluir este lançamento? Esta ação não pode ser desfeita.</p>
        <div id="lancamento-info" class="admin-ui-delete-modal-details">
            <p><strong>Projeto:</strong> <span id="lancamento-projeto"></span></p>
            <p><strong>Serviço:</strong> <span id="lancamento-servico"></span></p>
            <p><strong>Nome:</strong> <span id="lancamento-nome"></span></p>
        </div>
</x-admin.delete-modal>

<script>
    $(document).ready(function () {
        const table = $('#lancamentos-table-container');
        const rowSelection = 'input[name="lancamentos[]"]:enabled';

        const syncSelection = () => {
            const rows = table.find(rowSelection);
            const checkedCount = rows.filter(':checked').length;
            table.find('#select-all')
                .prop('checked', checkedCount > 0 && checkedCount === rows.length)
                .prop('indeterminate', checkedCount > 0 && checkedCount < rows.length);
        };

        table.on('change', '#select-all', function () {
            table.find(rowSelection).prop('checked', this.checked);
            syncSelection();
        });
        table.on('change', rowSelection, syncSelection);
        window.addEventListener('pageshow', syncSelection);
        syncSelection();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#filtros-form').on('submit', function() {
            $('#filtrosModal').modal('hide');
        });

        $('body').on('click', '.btn-delete', function (e) {
            e.preventDefault();
            var url = $(this).data('url');
            var projeto = $(this).data('projeto');
            var servico = $(this).data('servico');
            var nome = $(this).data('nome');

            $('#lancamento-projeto').text(projeto);
            $('#lancamento-servico').text(servico);
            $('#lancamento-nome').text(nome);

            $('#confirmDeleteButton').data('url', url);
            $('#confirmDeleteModal').modal('show', this);
        });

        $('#confirmDeleteButton').on('click', function () {
            var url = $(this).data('url');
            
            var currentParams = new URLSearchParams(window.location.search);
            var urlWithParams = url;
            
            if (currentParams.toString()) {
                urlWithParams += (url.includes('?') ? '&' : '?') + currentParams.toString();
            }
            
            $.ajax({
                url: urlWithParams,
                method: 'DELETE',
                success: function (response) {
                    if (response.table) {
                        table.html(response.table);
                        syncSelection();
                        $('#lancamentos-pagination-container').html(response.pagination);
                        $('#confirmDeleteModal').modal('hide');
                    } else {
                        location.reload();
                    }
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    alert('Ocorreu um erro ao tentar excluir o lançamento.');
                }
            });
        });
    });

    function togglePagination(checkbox) {
        var currentUrl = new URL(window.location.href);
        var params = new URLSearchParams(currentUrl.search);
        
        if (checkbox.checked) {
            params.delete('page_size');
        } else {
            params.set('page_size', '10000');
        }
        
        currentUrl.search = params.toString();
        window.location.href = currentUrl.toString();
    }
</script>

@endsection
