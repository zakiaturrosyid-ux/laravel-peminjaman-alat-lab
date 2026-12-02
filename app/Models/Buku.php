<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Buku extends Model
{
    protected $table = 'buku';

    protected $fillable = ['kategori_id', 'judul', 'tahun_terbit'];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function detail(): HasOne
    {
        return $this->hasOne(DetailBuku::class, 'buku_id');
    }

    public function penulis(): BelongsToMany
    {
        return $this->belongsToMany(Penulis::class, 'buku_penulis', 'buku_id', 'penulis_id');
    }
}