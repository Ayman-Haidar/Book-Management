<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['color', 'format', 'book_id'])]
class Cover extends Model
{
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
    
}
