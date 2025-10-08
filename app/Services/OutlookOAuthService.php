<?php

namespace App\Services;

use GuzzleHttp\Client;

class OutlookOAuthService
{
    public static function getAccessToken()
    {
        $client = new Client();

        $response = $client->post('https://login.microsoftonline.com/' . env('OUTLOOK_OAUTH_TENANT_ID') . '/oauth2/v2.0/token', [
            'form_params' => [
                'client_id' => env('OUTLOOK_OAUTH_CLIENT_ID'),
                'client_secret' => env('OUTLOOK_OAUTH_CLIENT_SECRET'),
                'grant_type' => 'refresh_token',
                'refresh_token' => env('OUTLOOK_OAUTH_REFRESH_TOKEN'),
                'scope' => 'offline_access https://outlook.office365.com/SMTP.Send',
            ],
        ]);

        $data = json_decode($response->getBody(), true);

        return $data['access_token'] ?? null;
    }
}
