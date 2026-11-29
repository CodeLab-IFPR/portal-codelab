@php
    $projeto = $projeto ?? null;
    $selectedTags = (array) old('tags', session()->hasOldInput() ? [] : ($projeto?->tags->modelKeys() ?? []));
@endphp

<div class="admin-ui-card admin-ui-card-form admin-ui-grid">
    <div class="admin-ui-field">
        <label for="inputNome" class="admin-ui-label">Nome:</label>
        <input type="text" name="nome" class="admin-ui-input @error('nome') is-invalid @enderror" id="inputNome"
            placeholder="Nome..." value="{{ old('nome', $projeto?->nome) }}">
        @error('nome')
            <div class="admin-ui-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="admin-ui-field">
        <label for="inputDescricao" class="admin-ui-label">Descrição:</label>
        <textarea name="descricao" class="admin-ui-input @error('descricao') is-invalid @enderror"
            id="inputDescricao" rows="5" placeholder="Descrição do Projeto...">{{ old('descricao', $projeto?->descricao) }}</textarea>
        @error('descricao')
            <div class="admin-ui-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="admin-ui-field admin-ui-project-tags">
        <label for="inputTags" id="inputTags-label" class="admin-ui-label">Tags:</label>
        <select name="tags[]" id="inputTags" class="admin-ui-input @error('tags') is-invalid @enderror"
            @error('tags') aria-invalid="true" aria-describedby="inputTags-error" @enderror multiple>
            @foreach($tags as $tag)
                <option value="{{ $tag->id }}" @selected(in_array($tag->id, $selectedTags))>{{ $tag->name }}</option>
            @endforeach
        </select>
        @error('tags')
            <div class="admin-ui-error" id="inputTags-error">{{ $message }}</div>
        @enderror
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const $ = window.jQuery;
            if (!$?.fn.select2) return;

            const tags = $('#inputTags');
            const field = tags.closest('.admin-ui-project-tags');
            tags.select2({
                width: '100%',
                dropdownParent: field,
                placeholder: 'Selecione tags',
                allowClear: true,
                closeOnSelect: false,
            });

            field.find('.select2-search__field').attr('aria-labelledby', 'inputTags-label').attr({
                'aria-invalid': tags.attr('aria-invalid'),
                'aria-describedby': tags.attr('aria-describedby'),
            });
        });
    </script>

    <div class="admin-ui-field">
        <span class="admin-ui-label">Status</span>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="status" id="inputStatus" @checked(old('status', !session()->hasOldInput() && $projeto?->status === 'concluido'))>
            <label class="form-check-label" for="inputStatus">
                Concluído
            </label>
        </div>
    </div>

    <div class="admin-ui-field">
        <label for="inputImagem" class="admin-ui-label">Imagem:</label>
        <div class="admin-ui-file-control">
            <label class="admin-ui-file-button" for="inputImagem">
                <i class="bi bi-cloud-arrow-up" aria-hidden="true"></i>
                <span class="admin-ui-file-name" data-admin-file-name>Nenhum arquivo selecionado</span>
            </label>
            <input type="file" name="imagem" id="inputImagem" class="admin-ui-file-native @error('imagem') is-invalid @enderror" accept="image/*">
        </div>
        @error('imagem')
            <div class="admin-ui-error">{{ $message }}</div>
        @enderror
    </div>

    @if ($projeto?->imagem)
        <figure class="mb-0">
            <figcaption class="admin-ui-file-current mb-2">Imagem atual</figcaption>
            <img src="{{ asset($projeto->imagem) }}" class="img-fluid rounded border" width="180" alt="Imagem atual de {{ $projeto->nome }}">
        </figure>
    @endif

    <img id="imagePreview" class="img-fluid rounded border" width="180" alt="Prévia da nova imagem" hidden>

    <script>
        document.getElementById('inputImagem').addEventListener('change', function (event) {
            const file = event.target.files[0];
            const imagePreview = document.getElementById('imagePreview');
            imagePreview.hidden = true;
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    imagePreview.src = e.target.result;
                    imagePreview.hidden = false;
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</div>
