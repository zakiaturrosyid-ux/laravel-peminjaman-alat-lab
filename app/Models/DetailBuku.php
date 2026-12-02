<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailBuku extends Model
{
    protected $table = 'detail_buku';

    protected $fillable = ['buku_id', 'isbn', 'jumlah_halaman'];

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }
}