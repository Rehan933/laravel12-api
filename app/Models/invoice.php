<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;

class invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_nota',
        'tanggal',
        'total_harga',
    ];

    public function items()
    {
        return $this->belongsToMany(item::class, 'invoice_items')
                    ->withPivot('jumlah', 'total_harga');
    }
}
