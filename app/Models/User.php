<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     * 
     * 
     */

protected $primaryKey= 'user_id';

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'username',
        'password',
        'role',
        'password_reset_token'
    ];
//1st id ennath task table ile foreign id,2nd user table ile id
//return $this->hasOne(Task::class, 'id', 'id');

    public function task()
    {
        return $this->hasOne(Task::class,'user_id','user_id');
    }


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',

    ];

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
        ];
    }

    public static function getUserListByRole($role, $user_id)
    {
        if ($role == 1) {
            return self::all(); // admin - all users
        } else {
            return self::where('user_id', $user_id)->get(); // normal user - only their own data
        }
    }

    public function isAdmin(): bool
    {
        return $this->role == 1;
    }

    public function isUser(): bool
    {
        return $this->role == 2;
    }
    public function deleteUser()
    {
        return $this->delete();
    }
}
