<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'openai' => [
        'key' => env('OPENAI_API_KEY'),
        'base_url' => env('OPENAI_BASE_URL', 'https://api.openai.com/v1'),
        'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
    ],

    'orbito' => [
        'providers' => (static function (): array {
            $raw = env('ORBITO_AI_PROVIDERS', '[]');
            $decoded = json_decode($raw, true);
            if (! is_array($decoded)) {
                return [];
            }

            $providers = [];
            foreach ($decoded as $provider) {
                if (! is_array($provider)) {
                    continue;
                }
                $key = trim((string) ($provider['key'] ?? ''));
                $baseUrl = rtrim(trim((string) ($provider['base_url'] ?? '')), '/');
                $model = trim((string) ($provider['model'] ?? ''));
                if ($key === '' || $baseUrl === '' || $model === '') {
                    continue;
                }
                $providers[] = ['key' => $key, 'base_url' => $baseUrl, 'model' => $model];
            }

            return $providers;
        })(),
    ],

];
