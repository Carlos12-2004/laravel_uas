<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Artist;
use App\Models\Song;
use App\Models\Youtube;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        return view('superadmin.dashboard');
    }

    public function index()
    {
        $genres = Genre::all();
        $artists = Artist::all();
        return view('superadmin.index', compact('genres', 'artists'));
    }

    // Detail Genre
    public function genre($id)
    {
        $genre = Genre::with('songs')->findOrFail($id);
        return view('superadmin.genre', compact('genre'));
    }

    // Detail Artist
    public function artist($id)
    {
        $artist = Artist::with('songs')->findOrFail($id);
        return view('superadmin.artist', compact('artist'));
    }

    // Fungsi pencarian
    public function search(Request $request)
    {
        $query = $request->get('q');
        $daftarlagu = Song::select('*', 'genres.name as genre', 'artists.name as artist')
            ->join('genres', 'songs.genre_id', 'genres.id')
            ->join('artists', 'songs.artist_id', 'artists.id')
            ->join('youtube_links', 'songs.id', 'youtube_links.song_id')
            ->where('genres.name', 'like', '%' . $query . '%')
            ->orWhere('songs.title', 'like', '%' . $query . '%')
            ->orWhere('artists.name', 'like', '%' . $query . '%')
            ->get();
        return view('superadmin.search', compact('query', 'daftarlagu'));
    }

    // Halaman tambah lagu
    public function tambah()
    {
        $artist = Artist::all();
        $genre = Genre::all();
        return view('superadmin.tambah', compact('artist', 'genre'));
    }

    // Proses tambah lagu
    public function process_tambah(Request $request)
    {
        $musik = Song::create([
            'title' => $request->judul,
            'artist_id' => $request->artist,
            'genre_id' => $request->genre,
        ]);
        Youtube::create([
            'youtube_url' => $request->link,
            'song_id' => $musik->id,
        ]);
        return redirect('/superadmin/dashboard');
    }

    // Hapus lagu
    public function hapus($id)
    {
        $song = Song::find($id);

        if ($song) {
            $song->delete();
            return redirect()->back()->with('success', 'Lagu berhasil dihapus.');
        }

        return redirect()->back()->with('error', 'Lagu tidak ditemukan.');
    }

    // Halaman edit lagu
    public function edit($id)
    {
        $musik = Song::where('id', $id)->first();
        $youtube = Youtube::where('song_id', $id)->first();
        $artist = Artist::all();
        $genre = Genre::all();

        return view('superadmin.edit', compact('musik', 'youtube', 'artist', 'genre'));
    }

    // Proses edit lagu
    public function process_edit(Request $request, $id)
    {
        Song::where('id', $id)->delete();
        Youtube::where('song_id', $id)->delete();

        $musik = Song::create([
            'title' => $request->judul,
            'artist_id' => $request->artist,
            'genre_id' => $request->genre,
        ]);
        Youtube::create([
            'youtube_url' => $request->link,
            'song_id' => $musik->id,
        ]);

        return redirect('/superadmin/dashboard');
    }

//////////////////////////////////////////////////////////
    public function showUser()
    {
        $users = User::all(); // Ambil semua pengguna
        return view('superadmin.users.index', compact('users'));
    }

    // Tampilkan form edit user
    public function edit_user($id)
    {
        $user = User::findOrFail($id); // Cari user berdasarkan ID
        return view('superadmin.users.edit', compact('user'));
    }

    // Update data user (khusus level)
    public function update(Request $request, $id)
    {
        $request->validate([
            'level' => 'required|string|in:user,admin,superadmin',
        ]);

        $user = User::findOrFail($id);
        $user->level = $request->level;
        $user->save();

        return redirect()->route('superadmin.users.index')->with('success', 'Level user berhasil diperbarui.');
    }

    // Hapus user
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('superadmin.users.index')->with('success', 'User berhasil dihapus.');
    }
}