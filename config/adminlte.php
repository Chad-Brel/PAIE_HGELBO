<?php

return [

    'title' => 'HGELBO | Système de Gestion de la Paie',
    'title_prefix' => '',
    'title_postfix' => '',

    'use_ico_only' => false,
    'use_full_favicon' => false,

    'google_fonts' => [
        'allowed' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | LOGO
    |--------------------------------------------------------------------------
    */

    'logo' => '<span class="brand-text font-weight-bold" style="font-size:18px">HGELBO</span>',
    'logo_img' => 'images/Logo_paie.png',
    'logo_img_class' => 'brand-image elevation-3 bg-white p-2',
    'logo_img_alt' => 'Logo HGELBO',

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

    /*
    |--------------------------------------------------------------------------
    | LAYOUT
    |--------------------------------------------------------------------------
    */

    'layout_fixed_sidebar' => true,
    'layout_fixed_navbar' => true,
    'layout_fixed_footer' => true,
    'layout_dark_mode' => false,

    'sidebar_mini' => false,
    'sidebar_collapse' => false,
    'sidebar_nav_accordion' => true,

    /*
    |--------------------------------------------------------------------------
    | URLs
    |--------------------------------------------------------------------------
    */

    'use_route_url' => true,
    'dashboard_url' => 'home',
    'logout_url' => 'logout',
    'login_url' => 'login',
    'register_url' => false,

    /*
    |--------------------------------------------------------------------------
    | MENU
    |--------------------------------------------------------------------------
    */

    'menu' => [

        [
            'text' => 'TABLEAU DE BORD',
            'url'  => '/',
            'icon' => 'fas fa-home',
        ],

        /*
        |--------------------------------------------------
        | RESSOURCES HUMAINES
        |--------------------------------------------------
        */

        ['header' => 'RESSOURCES HUMAINES'],

        [
            'text' => 'Agents',
            'icon' => 'fas fa-users',
            'submenu' => [
                [
                    'text' => 'Liste des agents',
                    'route' => 'agents.index',
                    'icon' => 'far fa-circle',
                ],
                [
                    'text' => 'Ajouter un agent',
                    'route' => 'agents.create',
                    'icon' => 'far fa-circle',
                ],
            ],
        ],

        /*
        |--------------------------------------------------
        | ORGANISATION HOSPITALIÈRE
        |--------------------------------------------------
        */

        ['header' => 'ORGANISATION HOSPITALIÈRE'],

        [
            'text' => 'Directions',
            'route' => 'directions.index',
            'icon' => 'fas fa-building',
        ],

        [
            'text' => 'Services',
            'route' => 'services.index',
            'icon' => 'fas fa-sitemap',
        ],

        [
            'text' => 'Grades',
            'route' => 'grades.index',
            'icon' => 'fas fa-id-badge',
        ],

        [
            'text' => 'Spécialités',
            'route' => 'specialites.index',
            'icon' => 'fas fa-user-md',
        ],

        [
            'text' => 'Diplômes',
            'route' => 'diplomes.index',
            'icon' => 'fas fa-graduation-cap',
        ],

        [
            'text' => 'Statuts',
            'route' => 'statuts.index',
            'icon' => 'fas fa-briefcase',
        ],

        /*
        |--------------------------------------------------
        | GESTION DE LA PAIE
        |--------------------------------------------------
        */

        ['header' => 'GESTION DE LA PAIE'],

        [
            'text' => 'Grille salariale',
            'route' => 'grilles.index',
            'icon' => 'fas fa-table',
        ],

        [
            'text' => 'Barèmes',
            'route' => 'baremes.index',
            'icon' => 'fas fa-calculator',
        ],

        [
            'text' => 'Calcul de paie',
            'route' => 'remunerations.index',
            'icon' => 'fas fa-money-bill-wave',
        ],

        /*
        |--------------------------------------------------
        | RAPPORTS
        |--------------------------------------------------
        */

        ['header' => 'RAPPORTS'],

        [
            'text' => 'Bulletins de paie',
            'route' => 'bulletins.index',
            'icon' => 'fas fa-file-invoice-dollar',
        ],

        [
            'text' => 'Situation mensuelle',
            'route' => 'situations.index',
            'icon' => 'fas fa-chart-bar',
        ],

        /*
        |--------------------------------------------------
        | PARAMÈTRES
        |--------------------------------------------------
        */

        ['header' => 'PARAMÈTRES'],

        [
            'text' => 'Utilisateurs',
            'route' => 'users.index',
            'icon' => 'fas fa-user-cog',
        ],

        [
            'text' => 'Sauvegarde',
            'route' => 'backup.index',
            'icon' => 'fas fa-database',
        ],

    ],

];