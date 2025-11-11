<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgentWidthdraw extends Model
{
    use HasFactory;
    protected $table = 'agent_widthdraw';

    protected $with= [
        "payment_method"
    ];



    public function payment_method()
    {
        return $this->belongsTo(PaymentMethod::class,'payment_id');
    }

    public function super_admin()
    {
        return $this->belongsTo(SuperAdmin::class,'super_admin_id');
    }


    public function agent()
    {
        return $this->belongsTo(Agent::class,'agent_id');
    }
}
