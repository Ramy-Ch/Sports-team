<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Annonce extends Model
{
    use Searchable;

    protected $fillable = ['titre', 'description', 'user_id'];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function toSearchableArray(): array
    {
        return [
            'titre' => $this->titre,
            'description' => $this->description,
        ];
    }
}
