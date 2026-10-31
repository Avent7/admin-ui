<?php

/*
 * Todo valor pode ser sobrescrito em runtime (ex.: no AppServiceProvider::boot) com closures,
 * que são avaliadas a cada render (auth/sessão já disponíveis):
 *
 *   AdminUi::brandColor(function () { return optional(auth()->user()->company)->primary_color; });
 *   AdminUi::menu(function () { return [...]; });
 *   AdminUi::set('user_avatar', function () { return auth()->user()->avatar_url; });
 */
return [

    // Nome exibido no <title> e no logo (quando não há imagem).
    'name' => env('ADMIN_UI_NAME', env('APP_NAME', 'Admin')),

    // Cor de acento (hex). Vira a variável CSS --brand-rgb e a classe Tailwind "brand".
    'brand_color' => env('ADMIN_UI_BRAND_COLOR', '4f46e5'),

    // Caminhos relativos a public/ (viram asset()) ou URLs absolutas. null = mostra o nome em texto.
    'logo' => null,
    'logo_mini' => null,
    'favicon' => null,

    // Avatar do usuário no topo (URL). null = ícone padrão.
    'user_avatar' => null,

    /*
     * Menu lateral. Tipos:
     *   ['type' => 'text', 'name' => 'Cadastros']                                   (título de seção)
     *   ['type' => 'link', 'name' => 'Usuários', 'url' => '/admin/users', 'icon' => 'fa-users', 'badge' => 3, 'target' => '_blank']
     *   ['type' => 'link-onclick', 'name' => 'Sair', 'url' => 'alert(1)', 'icon' => 'fa-x']  (url vira o onclick)
     * O item ativo é o link cujo path é o prefixo mais longo da URL atual.
     */
    'menu' => [],

    // Nomes de rota (ou caminhos "/..."). null = o recurso correspondente não aparece.
    'routes' => [
        'dashboard' => null,   // logo leva para cá (fallback: "/")
        'profile' => null,     // ícone de usuário no topo
        'logout' => null,
        'lang_switch' => null, // rota com 1 parâmetro {locale}; sem ela o seletor de idioma some
    ],

    // 'post' (padrão Laravel/Breeze) ou 'get'.
    'logout_method' => 'post',

    // Seletor de idioma. 'flag' opcional (caminho em public/).
    'languages' => [
        'pt' => ['label' => 'PT', 'title' => 'Português', 'flag' => null],
        'en' => ['label' => 'EN', 'title' => 'English', 'flag' => null],
    ],

    'features' => [
        'theme_toggle' => true, // botão dark/light
    ],

    // View extra renderizada no topo, antes do idioma (ex.: seletor de empresa). null = nada.
    'header_view' => null,

    // Usa o paginador do pacote como padrão em ->links() / ->paginate().
    'paginator' => false,

    /*
     * Assets. 'css' = CSS pré-compilado do pacote (publicado por `php artisan admin-ui:install`).
     * Se o projeto compila o próprio Tailwind (recomendado quando as telas usam classes novas),
     * aponte para o seu build: AdminUi::set('css', function () { return mix('css/admin.css'); });
     * Qualquer URL pode ser null para desligar (ex.: já carrega Alpine no seu layout).
     */
    'css' => 'vendor/admin-ui/admin-ui.css',
    'font_url' => 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',
    'icons_url' => 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css',
    'alpine_url' => 'https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js',
    'jquery_url' => null,
];
