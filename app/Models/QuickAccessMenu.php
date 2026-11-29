<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuickAccessMenu extends Model
{
    public const DEFAULT_ITEMS = ['novo_lancamento'];

    protected $table = 'quick_access_menu';

    protected $primaryKey = 'user_id';

    public $incrementing = false;

    public $timestamps = false;

    protected function casts(): array
    {
        return ['items' => 'array'];
    }

    public static function availableItems(User $user): array
    {
        $catalog = [
            'novo_lancamento' => ['Novo lançamento', 'lancamentos.create', 'Criar Lançamento'],
            'lancamentos' => ['Lançamentos', 'lancamentos.index', 'Visualizar Lançamento'],
            'projetos' => ['Projetos', 'projetos.index', 'Visualizar Projeto'],
            'servicos' => ['Serviços', 'servicos.index', 'Visualizar Serviço'],
            'tags' => ['Tags', 'tags.index', 'Criar Projeto'],
            'membros' => ['Membros', 'users.index', 'Visualizar Membro'],
            'parceiros' => ['Parceiros', 'parceiros.index', 'Visualizar Parceiro'],
            'certificados' => ['Certificados', 'certificados.index', 'Visualizar Certificado'],
            'editar_pagina' => ['Editar página', 'admin.frase_inicio.editar', 'Criar Frase'],
            'noticias' => ['Notícias', 'noticias.index', 'Visualizar Notícia'],
            'galeria' => ['Galeria', 'galeria.indexAdmin', 'Visualizar Galeria'],
            'contato' => ['Contato', 'mensagens.index', 'Visualizar Mensagem'],
            'submissoes' => ['Submissões', 'submissions.index', 'Visualizar Submissão'],
            'funcoes' => ['Funções', 'funcoes.index', 'Visualizar Função'],
            'permissoes' => ['Permissões', 'permissoes.index', 'Visualizar Permissão'],
            'perfil' => ['Editar perfil', 'profile.edit', null],
        ];

        $items = [];
        foreach ($catalog as $id => [$label, $route, $permission]) {
            if ($permission === null || $user->can($permission)) {
                $items[$id] = ['label' => $label, 'url' => route($route)];
            }
        }

        return $items;
    }
}
