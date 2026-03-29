<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Authentification par défaut
    |--------------------------------------------------------------------------
    |
    | Cette option définit le "guard" d'authentification par défaut et le
    | broker de réinitialisation de mot de passe pour votre application.
    |
    */
    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Gardes d'authentification
    |--------------------------------------------------------------------------
    |
    | Définissez chaque garde d'authentification pour votre application.
    | Supported: "session"
    |
    */
    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Fournisseurs d'utilisateurs
    |--------------------------------------------------------------------------
    |
    | Tous les gardes d'authentification ont un fournisseur d'utilisateurs,
    | qui définit comment les utilisateurs sont récupérés de votre base de données.
    | Nous utilisons Eloquent avec le modèle Employe.
    |
    */
    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\Employe::class,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Réinitialisation des mots de passe
    |--------------------------------------------------------------------------
    |
    | Ces options spécifient le comportement de la fonctionnalité de
    | réinitialisation de mot de passe de Laravel.
    |
    */
    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Délai d'expiration de confirmation de mot de passe
    |--------------------------------------------------------------------------
    |
    | Ici, vous pouvez définir le nombre de secondes avant l'expiration
    | de la fenêtre de confirmation de mot de passe.
    |
    */
    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),
];
