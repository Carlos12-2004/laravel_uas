<?php 

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Artist;
use App\Models\Song;
use App\Models\Youtube;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Dashboard Admin
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    // Halaman untuk melihat semua genre dan artist
    public function index()
    {
        // Ambil semua data genres dan artists
        $genres = Genre::all();
        $artists = Artist::all();
        return view('admin.index', compact('genres', 'artists'));
    }

    // Detail Genre
    public function genre($id)
    {
        // Ambil genre berdasarkan ID dan lagu terkait
        $genre = Genre::with('songs')->findOrFail($id);
        return view('admin.genre', compact('genre'));
    }

    // Detail Artist
    public function artist($id)
    {
        // Ambil artist berdasarkan ID dan lagu terkait
        $artist = Artist::with('songs')->findOrFail($id);
        return view('admin.artist', compact('artist'));
    }

    // Fungsi pencarian
    public function search(Request $request)
    {
        // Cari genre dan artist berdasarkan kata kunci
        $query = $request->get('q');
        $daftarlagu = Song::select('*', 'genres.name as genre', 'artists.name as artist')
            ->join('genres', 'songs.genre_id', 'genres.id')
            ->join('artists', 'songs.artist_id', 'artists.id')
            ->join('youtube_links', 'songs.id', 'youtube_links.song_id')
            ->where('genres.name', 'like', '%' . $query . '%')
            ->orWhere('songs.title', 'like', '%' . $query . '%')
            ->orWhere('artists.name', 'like', '%' . $query . '%')
            ->get();
        return view('admin.search', compact('query', 'daftarlagu'));
    }

    // Halaman tambah lagu
    public function tambah()
    {
        $artist = Artist::all();
        $genre = Genre::all();
        return view('admin.tambah', compact('artist', 'genre'));
    }

    // Proses tambah lagu
    public function process_tambah(Request $request)
    {
        $musik = Song::create([
            'title' => $request->judul,
            'artist_id' => $request->artist,
            'genre_id' => $request->genre
        ]);
        Youtube::create([
            'youtube_url' => $request->link,
            'song_id' => $musik->id
        ]);
        return redirect('/admin/dashboard');
    }

    // Hapus lagu
    public function hapus($id)
    {
        $song = Song::find($id);

        // Jika lagu ditemukan, hapus
        if ($song) {
            $song->delete();
            return redirect()->back()->with('success', 'Lagu berhasil dihapus.');
        }

        // Jika lagu tidak ditemukan
        return redirect()->back()->with('error', 'Lagu tidak ditemukan.');
    }

    // Halaman edit lagu
    public function edit($id)
    {
        $musik = Song::where('id', $id)->first();
        $youtube = Youtube::where('song_id', $id)->first();
        $artist = Artist::all();
        $genre = Genre::all();

        return view('admin.edit', compact('musik', 'youtube', 'artist', 'genre'));
    }
    
    // Proses edit lagu
    public function process_edit(Request $request, $id)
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

        return redirect('/admin/dashboard');
    }

    //Session destroy
    public function destroy(Request $request)
    {
    Auth::guard('web')->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login'); // Arahkan ke halaman login setelah logout
    }
}
