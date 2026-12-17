<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'price', 'category_id', 'image'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }

    // URL d'image utilisable partout : lien externe, fichier uploadé, ou image par défaut.
    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="400"><rect width="100%" height="100%" fill="#fdecd8"/><text x="50%" y="50%" font-size="80" text-anchor="middle" dominant-baseline="middle">🍽️</text></svg>';
            return 'data:image/svg+xml;charset=utf-8,' . rawurlencode($svg);
        }

        if (preg_match('#^https?://#', $this->image)) {
            return $this->image;
        }

        return asset('storage/' . $this->image);
    }
}
