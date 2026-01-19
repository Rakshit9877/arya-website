<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'users';

    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'role',
        'created_by',
        'name',
        'last_name',
        'email',
        'password',
        'country_code',
        'phone_number',
        'latitude',
        'longitude',
        'address',
        'dob',
        'wallet'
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
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function tattoo()
    {
        return $this->hasMany(WorkProfile::class)->where('image_type', 1)->orderBy('id', 'asc');
    }

    public function piercing()
    {
        return $this->hasMany(WorkProfile::class)->where('image_type', 2)->orderBy('id', 'asc');
    }
    public function tattoos()
    {
        return $this->hasOne(WorkProfile::class, 'user_id')->where('image_type', 1)->orderBy('id', 'asc');
    }

    public function piercings()
    {
        return $this->hasOne(WorkProfile::class, 'user_id')->where('image_type', 2);
    }
    public function workPlace()
    {
        return $this->hasMany(WorkProfile::class)->where('image_type', 3);
    }

    public function isUser()
    {
        return $this->role === 3;
    }



    public function availabilities()
    {
        return $this->hasOne(Availability::class, 'user_id', 'id')->orderBy('id', 'desc')->limit(1);
    }
    public function availabilitiesAll()
    {
        return $this->hasMany(Availability::class, 'user_id')->orderBy('id', 'desc')->where('start_time', '!=', null);
    }
    public function work_profiles()
    {
        return $this->hasMany(WorkProfile::class, 'user_id');
    }
    public function work_profiles_new()
    {
        return $this->hasMany(WorkProfile::class, 'user_id')->where('type', 3);
    }
    public function user_tags()
    {
        return $this->hasMany(UserTag::class, 'user_id');
    }
    public function posts()
    {
        return $this->hasMany(Post::class, 'user_id');
    }

    public function followers()
    {
        return $this->hasOne(Follower::class, 'user_to')->where('user_by', Auth()->user() ? Auth()->user()->id : 0);
    }
    public function followerCount()
    {
        return $this->hasMany(Follower::class, 'user_to');
    }
    public function followingCount()
    {
        return $this->hasMany(Follower::class, 'user_to');
    }
    public function reviews()
    {
        return $this->hasMany(Review::class, 'user_to');
    }
    public function rating()
    {
        return $this->hasMany(Review::class, 'user_to')->avg('rating');

    }
    public function ratingCount()
    {
        return $this->reviews()->count();

    }
    public function likeData()
    {
        return $this->hasOne(Like::class, 'user_to')->where('user_by', Auth::id());
    }

    public function roadmap()
    {
        return $this->hasMany(RoadMap::class, 'user_id')->where('status', 0)->with('roadmapStops')->orderBy('created_at', 'desc');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
