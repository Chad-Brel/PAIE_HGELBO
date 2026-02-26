<?php

return [

    /*
    |--------------------------------------------------------------------------
    | TITRE APPLICATION
    |--------------------------------------------------------------------------
    */

    'title' => 'HGELBO | Système de Gestion de la Paie',
    'title_prefix' => '',
    'title_postfix' => '',

    /*
    |--------------------------------------------------------------------------
    | FAVICON
    |--------------------------------------------------------------------------
    */

    'use_ico_only' => false,
    'use_full_favicon' => false,

    /*
    |--------------------------------------------------------------------------
    | GOOGLE FONTS
    |--------------------------------------------------------------------------
    */

    'google_fonts' => [
        'allowed' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | LOGO SIDEBAR
    |--------------------------------------------------------------------------
    */

    'logo' => '<span class="brand-text font-weight-bold" style="font-size:18px">HGELBO</span>',

    'logo_img' => 'images/Logo_paie.png',

    'logo_img_class' => 'brand-image elevation-3 bg-white p-2',

    'logo_img_alt' => 'Logo HGELBO',

    /*
    |--------------------------------------------------------------------------
    | LOGO PAGE LOGIN
    |--------------------------------------------------------------------------
    */

    'auth_logo' => [
        'enabled' => true,
        'img' => [
            'path' => 'images/Logo_paie.png',
            'alt' => 'HGELBO',
            'class' => '',
            'width' => 180,
            'height' => 180,
        ],
    ],

    'preloader' => [
        'enabled' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | LAYOUT PROFESSIONNEL
    |--------------------------------------------------------------------------
    */

    'layout_fixed_sidebar' => true,
    'layout_fixed_navbar' => true,
    'layout_fixed_footer' => true,
    'layout_dark_mode' => false,

    /*
    |--------------------------------------------------------------------------
    | CLASSES VISUELLES
    |--------------------------------------------------------------------------
    */

    'classes_body' => '',
    'classes_brand' => 'bg-white text-center py-3 shadow-sm',
    'classes_sidebar' => 'sidebar-dark-primary elevation-4',
    'classes_topnav' => 'navbar-white navbar-light border-bottom shadow-sm',
    'classes_content_wrapper' => 'bg-light',
    'classes_footer' => 'text-center small text-muted',

    /*
    |--------------------------------------------------------------------------
    | SIDEBAR
    |--------------------------------------------------------------------------
    */

    'sidebar_mini' => false,
    'sidebar_collapse' => false,
    'sidebar_nav_accordion' => true,
    'sidebar_scrollbar_theme' => 'os-theme-light',
    'sidebar_scrollbar_auto_hide' => 'leave',

    /*
    |--------------------------------------------------------------------------
    | URLS
    |--------------------------------------------------------------------------
    */

    'use_route_url' => false,
    'dashboard_url' => 'home',
    'logout_url' => 'logout',
    'login_url' => 'login',
    'register_url' => false,

    /*
    |--------------------------------------------------------------------------
    | MENU PRINCIPAL
    |--------------------------------------------------------------------------
    */

    'menu' => [

        /*
        |--------------------------------------------------------------------------
        | TABLEAU DE BORD
        |--------------------------------------------------------------------------
        */

        ['header' => 'TABLEAU DE BORD'],

        [
            'text' => 'Accueil',
            'url' => 'home',
            'icon' => 'fas fa-chart-line',
            'icon_color' => 'info',
        ],

        /*
        |--------------------------------------------------------------------------
        | GESTION RH
        |--------------------------------------------------------------------------
        */

        ['header' => 'GESTION DES RESSOURCES HUMAINES'],

        [
            'text' => 'Agents',
            'url' => 'agents',
            'icon' => 'fas fa-users',
            'icon_color' => 'primary',
        ],

        [
            'text' => 'Services',
            'url' => 'services',
            'icon' => 'fas fa-hospital',
            'icon_color' => 'success',
        ],

        [
            'text' => 'Contrats',
            'url' => 'contrats',
            'icon' => 'fas fa-file-signature',
            'icon_color' => 'warning',
        ],

        [
            'text' => 'Rémunérations',
            'url' => 'remunerations',
            'icon' => 'fas fa-money-bill-wave',
            'icon_color' => 'danger',
        ],

        /*
        |--------------------------------------------------------------------------
        | GESTION SALARIALE
        |--------------------------------------------------------------------------
        */

        ['header' => 'GESTION SALARIALE'],

        [
            'text' => 'Conférences salariales',
            'url' => 'conferences',
            'icon' => 'fas fa-chart-line',
            'icon_color' => 'purple',
        ],

        [
            'text' => 'Années',
            'url' => 'annees',
            'icon' => 'fas fa-calendar-alt',
            'icon_color' => 'teal',
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | PLUGINS
    |--------------------------------------------------------------------------
    */

    'plugins' => [],

    /*
    |--------------------------------------------------------------------------
    | LIVEWIRE
    |--------------------------------------------------------------------------
    */

    'livewire' => false,

];