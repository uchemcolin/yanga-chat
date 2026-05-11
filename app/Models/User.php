<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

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

    // Messages I've sent
    public function sentPrivateMessages()
    {
        return $this->hasMany(PrivateMessage::class, 'sender_id');
    }

    // Messages I've received
    public function receivedPrivateMessages()
    {
        return $this->hasMany(PrivateMessage::class, 'receiver_id');
    }

    // Get all users I've chatted with
    public function getChatPartners()
    {
        $sent = $this->sentPrivateMessages()->with('receiver')->get()->pluck('receiver');
        $received = $this->receivedPrivateMessages()->with('sender')->get()->pluck('sender');
        
        return $sent->merge($received)->unique('id');
    }
}
