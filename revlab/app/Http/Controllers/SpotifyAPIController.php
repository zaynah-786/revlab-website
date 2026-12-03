<?php

namespace App\Http\Controllers;

use App\Services\SpotifyAPI;

class SpotifyAPIController extends Controller
{
    public function index(SpotifyAPI $spotify)
    {
        $playlistId = '16AROuwrqcIkQYmTUeiiuq';

        $playlist = $spotify->getPlaylist($playlistId);

        return view('spotify.index', compact('playlist'));
    }
}
