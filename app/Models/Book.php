<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
#[Fillable(['title', 'author', 'published_year', 'is_available'])]
class Book extends Model
{
    //
}
