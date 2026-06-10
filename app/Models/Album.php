<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Photo;
use App\Models\Like;

class Album extends Model
{
    use HasFactory;

    public static function boot(){
        parent::boot();
        static::deleting(function($album){
            $album->photos()->delete();
        });
    }

    protected $fillable = [
        "user_id",
        "title",
        "status"
    ];

    public function photos(){
        return $this->hasMany(Photo::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function thumbnail(){
        return $this->hasOne(Photo::class)->orderBy("created_at","asc");
    }
}
