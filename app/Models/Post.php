<?php
// Menentukan namespace tempat kelas atau fungsi file ini berada.

namespace App\Models;

// Mengimpor Model sebagai dependensi yang mendukung fungsi file ini.
use Illuminate\Database\Eloquent\Model;

// Mendefinisikan model Eloquent untuk entri posting.
class Post extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    // Mendefinisikan data yang dimiliki oleh kelas ini.
    protected $fillable = [
        // Menetapkan judul post sebagai data wajib.
        'title',
        // Menetapkan isi post sebagai data wajib.
        'content',
    ];
}