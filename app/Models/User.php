<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

use App\Models\Album;
use App\Models\Photo;
use App\Models\Like;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public static function boot(){
        parent::boot();
        static::deleting(function($user){

            $user->photos()->each(function($photo){
                $photo->likes()->delete();
            });

            $user->albums()->delete();
            $user->photos()->delete();
            $user->likes()->delete();
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'email',
        'password',
        'role'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        // 'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function albums(){
        return $this->hasMany(Album::class);
    }

    public function photos(){
        return $this->hasMany(Photo::class);
    }

    public function likes(){
        return $this->hasMany(Like::class);
    }
}
