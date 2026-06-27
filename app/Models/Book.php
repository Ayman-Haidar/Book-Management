<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
#[Fillable(['title', 'author', 'published_year', 'is_available'])]
class Book extends Model
{
    public function cover()
    {
        return $this->hasOne(Cover::class);
    }
    public function review()
    {
        return $this->hasMany(Reviews::class);
    }
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
}
