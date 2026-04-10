<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Model Paths
    |--------------------------------------------------------------------------
    |
    | Define the paths where your Eloquent models are located. Prism will scan
    | these directories to discover models for auditing.
    |
    */

    'model_paths' => [
        app_path('Models'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Sensitive Field Patterns
    |--------------------------------------------------------------------------
    |
    | These are substrings that, if found in a mass-assignable ($fillable)
    | field name, trigger a security warning unless the field is also marked
    | as $hidden.
    |
    */

    'sensitive_field_patterns' => [
        'password',
        'token',
        'secret',
        'api_key',
        'private_key',
        'card_number',
        'pan',
        'cvv',
    ],

    /*
    |--------------------------------------------------------------------------
    | Rules
    |--------------------------------------------------------------------------
    |
    | Here you can configure specific audit rules. You can change their
    | severity to 'error' (fails CI), 'warn' (reported but doesn't fail CI), or 'ignore'.
    |
    */

    'rules' => [
        'sensitive_fillable_not_hidden'   => 'error',
        'cast_without_db_column'          => 'warn',
        'db_column_not_in_fillable'       => 'error',
        'factory_type_vs_cast_mismatch'   => 'error',
        'unguarded_model'                 => 'warn',
    ],

    /*
    |--------------------------------------------------------------------------
    | Ignored Models
    |--------------------------------------------------------------------------
    |
    | Provide an array of model class names that Prism should completely skip.
    |
    */

    'ignore' => [
        // App\Models\PersonalAccessToken::class,
    ],
];
