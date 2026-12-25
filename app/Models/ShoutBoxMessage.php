<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShoutBoxMessage extends Model
{
    use HasFactory;

    /** IP is for superadmins, the fingerprint for admins; nobody else gets either. */
    public function getHidden()
    {
        return match (auth()->user()?->role) {
            's' => [],
            'a' => ['ip'],
            default => ['ip', 'fp'],
        };
    }

    public function player(){
        return $this->hasOne(Player::class, 'id', 'player_id');
    }
}
