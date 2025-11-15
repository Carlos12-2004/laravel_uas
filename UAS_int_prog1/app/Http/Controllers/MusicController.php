<?php
namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Artist;
use App\Models\Song;
use App\Models\Youtube;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class MusicController extends Controller
{
    public function index()
    {
        // Ambil semua data genres dan artists
        $genres = Genre::all();
        $artists = Artist::all();
        // dd(Auth::user());
        return view('index', compact('genres', 'artists'));
    }

    public function genre($id)
    {
        // Ambil genre berdasarkan ID dan lagu terkait
        $genre = Genre::with('songs')->findOrFail($id);
        return view('genre', compact('genre'));
    }

    public function artist($id)
    {
        // Ambil artist berdasarkan ID dan lagu terkait
        $artist = Artist::with('songs')->findOrFail($id);
        return view('artist', compact('artist'));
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
        return view('search', compact('query','daftarlagu'));
    }

    public function tambah()
    {
        $artist = Artist::all();
        $genre = Genre::all();
        return view('tambah', compact('artist','genre'));
    }

    public function process_tambah(Request $request)
    {
        $musik = Song::create([
            'title'=>$request->judul,
            'artist_id'=>$request->artist,
            'genre_id'=>$request->genre
        ]);
        Youtube::create([
            'youtube_url'=>$request->link,
            'song_id'=>$musik->id
        ]);
        return redirect('/');
    }

    public function hapus($id)
    {
        Song::where("id",$id)->delete();
        Youtube::where("song_id",$id)->delete();
        return redirect('/');
    }

    public function edit($id)
    {
        $musik = Song::where('id', $id)->first();
        $youtube = Youtube::where('song_id', $id)->first();
        $artist = Artist::all();
        $genre = Genre::all();

        return view('edit', compact('musik', 'youtube', 'artist', 'genre'));
    }
    
    public function process_edit(Request $request,$id)
    {
        Song::where("id",$id)->delete();
        Youtube::where("song_id",$id)->delete();
        
        $musik = Song::create([
            'title'=>$request->judul,
            'artist_id'=>$request->artist,
            'genre_id'=>$request->genre
        ]);
        Youtube::create([
            'youtube_url'=>$request->link,
            'song_id'=>$musik->id
        ]);

        return redirect('/');
    }
}