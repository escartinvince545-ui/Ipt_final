<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'description', 'popularity'];

    public function artworks()
    {
        return $this->belongsToMany(Artwork::class, 'artwork_category');
    }
}
