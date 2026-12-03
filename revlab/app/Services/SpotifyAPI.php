<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class SpotifyAPI
{
    private string $clientId;
    private string $clientSecret;

    public function __construct(string $clientId, string $clientSecret)
    {
        $this->clientId = $clientId;
        $this->clientSecret = $clientSecret;
    }

    public function getAccessToken(): string
    {
        $response = Http::asForm()
            ->withBasicAuth($this->clientId, $this->clientSecret)
            ->post('https://accounts.spotify.com/api/token', [
                'grant_type' => 'client_credentials',
            ]);

        $response->throw();

        return $response->json('access_token');
    }

    public function getPlaylist(string $playlistId): array
    {
        $token = $this->getAccessToken();

        $response = Http::withToken($token)
            ->get("https://api.spotify.com/v1/playlists/{$playlistId}");

        $response->throw();

        return $response->json();
    }
}
