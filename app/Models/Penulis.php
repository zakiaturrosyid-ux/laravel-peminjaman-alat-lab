<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Penulis extends Model
{
    protected $table = 'penulis';

    protected $fillable = ['nama'];

    public function bukus(): BelongsToMany
    {
        return $this->belongsToMany(Buku::class, 'buku_penulis', 'penulis_id', 'buku_id');
    }
}