@extends('layouts.admin')

@section('title', 'Editar página')

@section('breadcrumb')
    <x-admin.breadcrumb :items="[
        ['label' => 'Início', 'url' => route('admin')],
        ['label' => 'Editar página'],
    ]" />
@endsection

@section('content')
<div class="admin-ui-page admin-ui-page-fluid">
    <div class="admin-ui-intro">
        <div class="admin-ui-intro-copy">
            <h1 class="admin-ui-title">Editar página</h1>
        </div>
    </div>

    <hr class="admin-ui-divider">

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.frase_inicio.atualizar') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="admin-ui-card admin-ui-card-form admin-ui-grid">
            <div class="admin-ui-field">
                <label for="frase_inicio" class="admin-ui-label">Frase Tela Inicial*</label>
                <textarea name="frase_inicio" id="frase_inicio" class="admin-ui-input @error('frase_inicio') is-invalid @enderror" rows="3" required>{{ old('frase_inicio', $fraseInicio->frase ?? '') }}</textarea>
                @error('frase_inicio')
                    <div class="admin-ui-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="admin-ui-field">
                <label for="frase_sobre" class="admin-ui-label">Frase Sobre Nós*</label>
                <textarea name="frase_sobre" id="frase_sobre" class="admin-ui-input @error('frase_sobre') is-invalid @enderror" rows="3" required>{{ old('frase_sobre', $fraseSobre->frase ?? '') }}</textarea>
                @error('frase_sobre')
                    <div class="admin-ui-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-3">
                <div class="col-12 col-lg-4">
                    <div class="admin-ui-field">
                        <label for="titulo_1" class="admin-ui-label">Título 1</label>
                        <input type="text" name="titulo_1" id="titulo_1" class="admin-ui-input @error('titulo_1') is-invalid @enderror" value="{{ old('titulo_1', $titulo_1->frase ?? '') }}">
                        @error('titulo_1')
                            <div class="admin-ui-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-12 col-lg-4">
                    <div class="admin-ui-field">
                        <label for="titulo_2" class="admin-ui-label">Título 2</label>
                        <input type="text" name="titulo_2" id="titulo_2" class="admin-ui-input @error('titulo_2') is-invalid @enderror" value="{{ old('titulo_2', $titulo_2->frase ?? '') }}">
                        @error('titulo_2')
                            <div class="admin-ui-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-12 col-lg-4">
                    <div class="admin-ui-field">
                        <label for="titulo_3" class="admin-ui-label">Título 3</label>
                        <input type="text" name="titulo_3" id="titulo_3" class="admin-ui-input @error('titulo_3') is-invalid @enderror" value="{{ old('titulo_3', $titulo_3->frase ?? '') }}">
                        @error('titulo_3')
                            <div class="admin-ui-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-12 col-lg-6">
                    <div class="admin-ui-field">
                        <label for="nome_organizacao" class="admin-ui-label">Nome da Organização*</label>
                        <input type="text" name="nome_organizacao" id="nome_organizacao" class="admin-ui-input @error('nome_organizacao') is-invalid @enderror" value="{{ old('nome_organizacao', $nomeOrganizacao->frase ?? '') }}" required>
                        @error('nome_organizacao')
                            <div class="admin-ui-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="admin-ui-field">
                        <label for="nos_encontre_online" class="admin-ui-label">Nos Encontre Online (Link):</label>
                        <input type="url" name="nos_encontre_online" id="nos_encontre_online" class="admin-ui-input @error('nos_encontre_online') is-invalid @enderror" value="{{ old('nos_encontre_online', $nosEncontreOnline->frase ?? '') }}">
                        @error('nos_encontre_online')
                            <div class="admin-ui-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="admin-ui-field">
                <label for="endereco" class="admin-ui-label">Endereço*</label>
                <textarea name="endereco" id="endereco" class="admin-ui-input @error('endereco') is-invalid @enderror" rows="2" required>{{ old('endereco', $endereco->frase ?? '') }}</textarea>
                @error('endereco')
                <div class="admin-ui-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-3">
                <div class="col-12 col-lg-6">
                    <div class="admin-ui-field">
                        <label for="icon_logo" class="admin-ui-label">Logo</label>
                        <div class="admin-ui-file-control">
                            <label class="admin-ui-file-button" for="icon_logo">
                                <i class="bi bi-cloud-arrow-up" aria-hidden="true"></i>
                                <span class="admin-ui-file-name" data-admin-file-name>Nenhum arquivo selecionado</span>
                            </label>
                            <input type="file" name="icon_logo" id="icon_logo" class="admin-ui-file-native @error('icon_logo') is-invalid @enderror" accept="image/*">
                        </div>
                        <div class="admin-ui-helper">jpeg, png ou jpg</div>
                        @error('icon_logo')
                            <div class="admin-ui-error">{{ $message }}</div>
                        @enderror
                        @if ($iconLogo?->frase)
                            <p class="admin-ui-file-current">Logo atual</p>
                            <img src="{{ asset($iconLogo->frase) }}" class="img-fluid rounded border" width="96" alt="Logo atual">
                        @endif
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="admin-ui-field">
                        <label for="fav_icon" class="admin-ui-label">Favicon</label>
                        <div class="admin-ui-file-control">
                            <label class="admin-ui-file-button" for="fav_icon">
                                <i class="bi bi-cloud-arrow-up" aria-hidden="true"></i>
                                <span class="admin-ui-file-name" data-admin-file-name>Nenhum arquivo selecionado</span>
                            </label>
                            <input type="file" name="fav_icon" id="fav_icon" class="admin-ui-file-native @error('fav_icon') is-invalid @enderror" accept="image/*">
                        </div>
                        <div class="admin-ui-helper">png, jpeg ou jpg</div>
                        @error('fav_icon')
                            <div class="admin-ui-error">{{ $message }}</div>
                        @enderror
                        @if($favIcon && $favIcon->frase)
                            <div class="admin-ui-file-current text-break">
                                <small>Favicon atual: {{ basename($favIcon->frase) }}</small>
                                <img src="{{ asset($favIcon->frase) }}" class="d-block mt-2" width="32" height="32" alt="Favicon atual">
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <hr class="admin-ui-divider my-0">

            <div class="admin-ui-field">
                <label for="seo_title" class="admin-ui-label">SEO - Title</label>
                <input type="text" name="seo_title" id="seo_title" class="admin-ui-input @error('seo_title') is-invalid @enderror" value="{{ old('seo_title', $seoTitle->frase ?? '') }}">
                @error('seo_title')
                    <div class="admin-ui-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="admin-ui-field">
                <label for="seo_descricao" class="admin-ui-label">SEO - Descrição</label>
                <textarea name="seo_descricao" id="seo_descricao" class="admin-ui-input @error('seo_descricao') is-invalid @enderror" rows="3">{{ old('seo_descricao', $seoDescricao->frase ?? '') }}</textarea>
                @error('seo_descricao')
                <div class="admin-ui-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="admin-ui-field">
                <label for="seo_author" class="admin-ui-label">SEO - Autor</label>
                <input type="text" name="seo_author" id="seo_author" class="admin-ui-input @error('seo_author') is-invalid @enderror" value="{{ old('seo_author', $seoAuthor->frase ?? '') }}">
                @error('seo_author')
                    <div class="admin-ui-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="admin-ui-field">
                <label for="seo_keywords" class="admin-ui-label">SEO - Palavras-chave</label>
                <textarea name="seo_keywords" id="seo_keywords" class="admin-ui-input @error('seo_keywords') is-invalid @enderror" rows="3">{{ old('seo_keywords', $seoKeywords->frase ?? '') }}</textarea>
                @error('seo_keywords')
                    <div class="admin-ui-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="admin-ui-actions">
            <button type="submit" class="admin-ui-btn admin-ui-btn-primary">
                <i class="fa-regular fa-floppy-disk" aria-hidden="true"></i> Salvar
            </button>
        </div>
    </form>
</div>
@endsection
