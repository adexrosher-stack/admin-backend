<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'date',
        'author',
        'category',
        'description',
        'image',       
        'image_source',
        'content',
    ];

  
    protected $appends = ['image_url'];

    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return null;
        }

       
        if (str_starts_with($this->image, 'http')) {
            return $this->image;
        }

       
        return Storage::url($this->image); 
    }
}
