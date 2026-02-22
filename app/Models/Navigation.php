<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Navigation extends Model
{
    use HasFactory;

    protected $fillable = [
        'label',
        'page_id',
    ];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }
}