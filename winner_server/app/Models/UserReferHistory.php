<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserReferHistory extends Model
{
    use HasFactory;
    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'agent_referral_histories';

    public function agent()
    {
        return $this->belongsTo(Agent::class, 'referral_id');
    }

    public function ref_user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
