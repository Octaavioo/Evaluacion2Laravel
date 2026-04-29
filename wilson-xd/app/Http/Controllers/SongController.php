<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Song;
use Illuminate\Support\Facades\Auth;

class SongController extends Controller
{

    public function index()
    {
        $user = Auth::user();


        $songs = collect([
            (object) [
                'id' => 1,
                'title' => 'Neon Dreams',
                'artist' => 'Virtual Sky',
                'created_at' => '2026-01-10'
            ],
            (object) [
                'id' => 2,
                'title' => 'Pixel Hearts',
                'artist' => 'Codewave',
                'created_at' => '2026-01-12'
            ],
            (object) [
                'id' => 3,
                'title' => 'Midnight Drive',
                'artist' => 'Synth Riders',
                'created_at' => '2026-01-15'
            ],
            (object) [
                'id' => 4,
                'title' => 'Digital Sunset',
                'artist' => 'Neon Pulse',
                'created_at' => '2026-01-18'
            ],
        ]);

        return view('lares.lares', compact('songs', 'user'));
    }


    public function download($id)
    {
        $user = Auth::user();

        // 💾 límite de 3 canciones
        if ($user->songs()->count() >= 3) {
            return redirect('/blue-screen');
        }

        // 🚫 evitar duplicados
        if ($user->songs()->where('song_id', $id)->exists()) {
            return back();
        }

        // 📥 agregar canción a biblioteca
        $user->songs()->attach($id);

        return back();
    }


    public function library()
    {
        $user = Auth::user();
        $songs = $user->songs;

        return view('musica.index', compact('songs', 'user'));
    }


    public function remove($id)
    {
        $user = Auth::user();

        $user->songs()->detach($id);

        return back();
    }
}
