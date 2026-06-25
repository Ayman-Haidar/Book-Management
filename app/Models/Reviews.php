<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['reviewer_name', 'comment', 'rating', 'book_id'])]

class Reviews extends Model
{
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
