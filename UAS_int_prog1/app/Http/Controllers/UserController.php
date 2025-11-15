<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Artist;
use App\Models\Song;
use App\Models\Youtube;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class UserController extends Controller
{
    public function dashboard()
    {
        return view('user.dashboard');
    }

    public function index()
    {
        // Ambil semua data genres dan artists
        $genres = Genre::all();
        $artists = Artist::all();
        // dd(Auth::user());
        return view('user.index', compact('genres', 'artists'));
    }

    public function genre($id)
    {
        // Ambil genre berdasarkan ID dan lagu terkait
        $genre = Genre::with('songs')->findOrFail($id);
        return view('user.genre', compact('genre'));
    }

    public function artist($id)
    {
        // Ambil artist berdasarkan ID dan lagu terkait
        $artist = Artist::with('songs')->findOrFail($id);
        return view('user.artist', compact('artist'));
    }

    public function search(Request $request)
    {
        // Cari genre dan artist berdasarkan kata kunci
        $query = $request->get('q');
        $daftarlagu = Song::select('*','genres.name as genre','artists.name as artist')
        ->join('genres','songs.genre_id','genres.id')->join('artists','songs.artist_id','artists.id')
        ->join('youtube_links','songs.id','youtube_links.song_id')
        ->where('genres.name','like','%'.$query.'%')
        ->orWhere('songs.title','like','%'.$query.'%')
        ->orWhere('artists.name','like','%'.$query.'%')->get();
        // dd($daftarlagu);
        return view('user.search', compact('query','daftarlagu'));
    }
}
