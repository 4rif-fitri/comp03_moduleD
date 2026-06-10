<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Album;
use App\Models\User;
use App\Models\Like;

class Photo extends Model
{
    use HasFactory;

    public static function boot(){
        parent::boot();
        static::deleting(function($photo){
            $photo->likes()->delete();
        });
    }

    protected $fillable = [
        "user_id",
        "album_id",
        "url"
    ];

    public function likes(){
        return $this->hasMany(Like::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function album(){
        return $this->belongsTo(Album::class);
    }
}
