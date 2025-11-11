<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Passport\HasApiTokens;

class Agent extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    protected $guard = 'agent';
    protected $table = 'agents';

    protected $fillable = [
        'name','phone', 'password','image','2dpercent','3dpercent','cryptonpercent',
        'city_id','commission','refer_count','referral_id',	'referral'
    ];

    protected $hidden = [
      'password', 'remember_token',
    ];

    public function cash_ins()
    {
        return $this->hasMany(CashIn::class);
    }

    public function cash_outs()
    {
        return $this->hasMany(CashOut::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }



    public function credit_out_histories()
    {
        return $this->hasMany(CreditOutHistory::class, 'agent_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'agent_id');
    }

    public function commission_histories()
    {
        return $this->hasMany(CommissionHistory::class, 'agent_id');
    }
}
