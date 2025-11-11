<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BettingHistory extends Model
{
    use HasFactory;

    public function user() {
        return $this->belongsTo(User::class, "username", "user_code");
    }

    public function game_provider(){
        return $this->belongsTo(GameProvider::class, "p_code", "p_code");
    }
}
