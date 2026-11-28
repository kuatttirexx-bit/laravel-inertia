<?php
// Menentukan namespace tempat kelas atau fungsi file ini berada.

namespace App\Http\Controllers;

// Mengimpor model Post untuk operasi data posting.
use App\Models\Post;
// Mengimpor Inertia untuk merender halaman Vue dari Laravel.
use Inertia\Inertia;
// Mengimpor tipe permintaan HTTP untuk membaca data form.
use Illuminate\Http\Request;
// Mengimpor fasad redirect untuk mengarahkan respons pengguna.
use Illuminate\Support\Facades\Redirect;

// Mendefinisikan controller CRUD untuk posting.
class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // Menampilkan daftar data pada tampilan indeks.
    public function index()
    {
        // Mengambil daftar post terbaru untuk ditampilkan.
        $posts = Post::latest()->get();
        // Mengembalikan tampilan Inertia Post/Index beserta datanya.
        return Inertia::render('Post/Index', [
            // Mengirim daftar post ke tampilan indeks.
            'posts' => $posts,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    // Menampilkan formulir untuk membuat entri baru.
    public function create()
    {
        // Mengembalikan tampilan Inertia Post/Create beserta datanya.
        return Inertia::render('Post/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    // Memvalidasi dan menyimpan entri baru ke database.
    public function store(Request $request)
    {
        // Memvalidasi data form sebelum disimpan atau diperbarui.
        $request->validate([
            // Mendefinisikan judul post sebagai field wajib.
            'title'   => 'required',
            // Mendefinisikan isi post sebagai field wajib.
            'content' => 'required',
        ]);

        // Membuat record post baru dari input tervalidasi.
        $post = Post::create([
            // Mendefinisikan judul post sebagai field wajib.
            'title'   => $request->title,
            // Mendefinisikan isi post sebagai field wajib.
            'content' => $request->content,
        ]);

        // Mengalihkan pengguna hanya jika post berhasil disimpan.
        if ($post) {
            // Mengalihkan pengguna ke route posts.index setelah aksi selesai.
            return Redirect::route('posts.index')
                // Menambahkan pesan hasil aksi pada respons redirect.
                ->with('message', 'Data Berhasil Disimpan!');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    // Mencari entri lalu menampilkan formulir pengeditannya.
    public function edit($id)
    {
        // Mencari post berdasarkan ID atau mengembalikan 404.
        $post = Post::findOrFail($id);
        // Mengembalikan tampilan Inertia Post/Edit beserta datanya.
        return Inertia::render('Post/Edit', [
            // Mengirim satu post ke tampilan edit.
            'post' => $post,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    // Memvalidasi dan memperbarui entri yang dipilih.
    public function update(Request $request, $id)
    {
        // Memvalidasi data form sebelum disimpan atau diperbarui.
        $request->validate([
            // Mendefinisikan judul post sebagai field wajib.
            'title'   => 'required',
            // Mendefinisikan isi post sebagai field wajib.
            'content' => 'required',
        ]);

        // Mencari post berdasarkan ID atau mengembalikan 404.
        $post = Post::findOrFail($id);
        $post->update([
            // Mendefinisikan judul post sebagai field wajib.
            'title'   => $request->title,
            // Mendefinisikan isi post sebagai field wajib.
            'content' => $request->content,
        ]);

        // Mengalihkan pengguna ke route posts.index setelah aksi selesai.
        return Redirect::route('posts.index')
            // Menambahkan pesan hasil aksi pada respons redirect.
            ->with('message', 'Data Berhasil Diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    // Menghapus entri yang dipilih.
    public function destroy($id)
    {
        // Mencari post berdasarkan ID atau mengembalikan 404.
        $post = Post::findOrFail($id);
        // Menghapus record post dari database.
        $post->delete();

        // Mengalihkan pengguna ke route posts.index setelah aksi selesai.
        return Redirect::route('posts.index')
            // Menambahkan pesan hasil aksi pada respons redirect.
            ->with('message', 'Data Berhasil Dihapus!');
    }
}
