<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use Spatie\LaravelPasskeys\Models\Concerns\HasPasskeys;
use Spatie\LaravelPasskeys\Models\Concerns\InteractsWithPasskeys;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements HasPasskeys
{
    use HasApiTokens;

    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use HasProfilePhoto {
        defaultProfilePhotoUrl as jetstreamDefaultProfilePhotoUrl;
    }
    use HasRoles;
    use InteractsWithPasskeys;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'name',
        'email',
        'password',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'username';
    }

    /**
     * De gebruikersnaam zoals hij overal getoond wordt: met een hoofdletter (gelijk aan de app).
     */
    public function displayName(): string
    {
        return Str::ucfirst($this->username);
    }

    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function getTotalGamesPlayedAttribute()
    {
        return $this->gamePlayers()->count();
    }

    public function gamePlayers()
    {
        return $this->hasMany(GamePlayer::class);
    }

    public function albums(): HasMany
    {
        return $this->hasMany(Album::class);
    }

    public function games()
    {
        return $this->belongsToMany(Game::class, 'game_players')
            ->withPivot(['position', 'points', 'is_winner', 'cup_photo_path'])
            ->withTimestamps();
    }

    public function getTotalPointsAttribute()
    {
        return $this->gamePlayers()->sum('points');
    }

    public function getTotalGamesWonAttribute()
    {
        return $this->gamePlayers()->where('is_winner', true)->count();
    }

    public function getTotalCupsWonAttribute()
    {
        return $this->gamePlayers()->where('position', 1)->count();
    }

    public function scopeSearch($query, string $search = '')
    {
        $query->where('name', 'like', "%{$search}%")
            ->orWhere('username', 'like', "%{$search}%");
    }

    public function scopeBanned($query)
    {
        return $query->where('is_banned', true);
    }

    public function scopeNotBanned($query)
    {
        return $query->where('is_banned', false);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_banned' => 'boolean',
        ];
    }

    /**
     * Zonder eigen foto: de standaardfoto uit members/, anders Jetstream-initialen.
     */
    protected function defaultProfilePhotoUrl(): string
    {
        return $this->profile?->image_path
            ? asset('storage/'.ltrim($this->profile->image_path, '/'))
            : $this->jetstreamDefaultProfilePhotoUrl();
    }
}
