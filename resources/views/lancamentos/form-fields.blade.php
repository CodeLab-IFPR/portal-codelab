@php
    $lancamento = $lancamento ?? null;
    $dataInicio = $lancamento ? \Carbon\Carbon::parse($lancamento->data_inicio)->toDateString() : '';
    $dataFinal = $lancamento ? \Carbon\Carbon::parse($lancamento->data_final)->toDateString() : '';
@endphp

<div class="admin-ui-card admin-ui-card-form">
    <div class="admin-ui-grid admin-ui-grid-2 admin-ui-lancamento-fields">
        <div class="admin-ui-field">
            <label for="projeto_id" class="admin-ui-label">Projeto*</label>
            <select id="projeto_id" name="projeto_id" data-lancamento-select class="form-select admin-ui-input @error('projeto_id') is-invalid @enderror" @error('projeto_id') aria-invalid="true" aria-describedby="projeto_id-error" @enderror required>
                @foreach ($projetos as $projeto)
                    <option value="{{ $projeto->id }}" @selected(old('projeto_id', $lancamento?->projeto_id) == $projeto->id)>
                        {{ $projeto->nome }}
                    </option>
                @endforeach
            </select>
            @error('projeto_id')
                <p class="admin-ui-error" id="projeto_id-error">{{ $message }}</p>
            @enderror
        </div>
        <div class="admin-ui-field">
            <label for="servico_id" class="admin-ui-label">Serviço*</label>
            <select id="servico_id" name="servico_id" data-lancamento-select class="form-select admin-ui-input @error('servico_id') is-invalid @enderror" @error('servico_id') aria-invalid="true" aria-describedby="servico_id-error" @enderror required>
                @foreach ($servicos as $servico)
                    <option value="{{ $servico->id }}" @selected(old('servico_id', $lancamento?->servico_id) == $servico->id)>
                        {{ $servico->descricao }}
                    </option>
                @endforeach
            </select>
            @error('servico_id')
                <p class="admin-ui-error" id="servico_id-error">{{ $message }}</p>
            @enderror
        </div>
        <div class="admin-ui-field">
            <label for="data_inicio" class="admin-ui-label">Data de início*</label>
        <input type="date" id="data_inicio" name="data_inicio" data-admin-date class="admin-ui-input @error('data_inicio') is-invalid @enderror" @error('data_inicio') aria-invalid="true" aria-describedby="data_inicio-error" @enderror value="{{ old('data_inicio', $dataInicio) }}" required>
            @error('data_inicio')
                <p class="admin-ui-error" id="data_inicio-error">{{ $message }}</p>
            @enderror
        </div>
        <div class="admin-ui-field">
            <label for="data_final" class="admin-ui-label">Data final*</label>
        <input type="date" id="data_final" name="data_final" data-admin-date data-admin-date-start="data_inicio" class="admin-ui-input @error('data_final') is-invalid @enderror" @error('data_final') aria-invalid="true" aria-describedby="data_final-error" @enderror value="{{ old('data_final', $dataFinal) }}" required>
            @error('data_final')
                <p class="admin-ui-error" id="data_final-error">{{ $message }}</p>
            @enderror
        </div>
        <div class="admin-ui-field">
            <label for="horas_trabalhadas" class="admin-ui-label">Horas trabalhadas*</label>
            <input type="number" id="horas_trabalhadas" name="horas_trabalhadas" class="admin-ui-input @error('horas_trabalhadas') is-invalid @enderror" @error('horas_trabalhadas') aria-invalid="true" aria-describedby="horas_trabalhadas-error" @enderror value="{{ old('horas_trabalhadas', $lancamento?->horas_trabalhadas) }}" required>
            @error('horas_trabalhadas')
                <p class="admin-ui-error" id="horas_trabalhadas-error">{{ $message }}</p>
            @enderror
        </div>
        <div class="admin-ui-field">
            <label for="link" class="admin-ui-label">Link*</label>
            <input type="url" id="link" name="link" class="admin-ui-input @error('link') is-invalid @enderror" @error('link') aria-invalid="true" aria-describedby="link-error" @enderror value="{{ old('link', $lancamento?->link) }}" required>
            @error('link')
                <p class="admin-ui-error" id="link-error">{{ $message }}</p>
            @enderror
        </div>
        <div class="admin-ui-field admin-ui-detail-full">
            <label for="descricao" class="admin-ui-label">Descrição</label>
            <textarea id="descricao" name="descricao" class="admin-ui-textarea @error('descricao') is-invalid @enderror" @error('descricao') aria-invalid="true" aria-describedby="descricao-error" @enderror rows="3" maxlength="300">{{ old('descricao', $lancamento?->descricao) }}</textarea>
            @error('descricao')
                <p class="admin-ui-error" id="descricao-error">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>

@include('lancamentos.select-script')
    <x-admin.date-picker />
