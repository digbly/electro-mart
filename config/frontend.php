<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Public front end
    |--------------------------------------------------------------------------
    |
    | `per_page` controls how many posts are shown per page across the public
    | blog listings (home, category and search).
    |
    */

    'per_page' => 9,

    /*
    |--------------------------------------------------------------------------
    | Locale routing fallback
    |--------------------------------------------------------------------------
    |
    | Language codes are read from the languages table for the route
    | constraint. These codes are used only when that table is not available
    | yet (for example during installation or before test migrations run).
    |
    */

    'fallback_locales' => ['en', 'vi'],

    /*
    |--------------------------------------------------------------------------
    | Sidebar
    |--------------------------------------------------------------------------
    |
    | Number of posts shown in the "recent" and "popular" sidebar widgets.
    |
    */

    'sidebar' => [
        'recent' => 5,
        'popular' => 5,
    ],

];
