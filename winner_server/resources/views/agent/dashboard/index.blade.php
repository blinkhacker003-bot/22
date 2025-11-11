@extends('agent.backend_layout.app')

@section('title', 'agent Dashboard')

@section('dashboard-active', 'active')

@section('content')
<div id="over_all_amount">
    
    <div class="row">
        <div class="over_all_amount">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>{{$agent->commission ?? 0}}</h3>
                    <p>Total Referal Amount</p>
                </div>
                <div class="icon">
                    <i class="nav-icon fas fa-file-invoice"></i>
                </div>
            </div>
        </div>
        <div class="over_all_amount">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{$agent->users->count()}}</h3>
                    <p>Total Users</p>
                </div>
                <div class="icon">
                    <i class="fas fa-trophy"></i>
                </div>
            </div>
        </div>
        <div class="over_all_amount">
            
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{$agent->referral}}</h3>
                <p>Referal Code</p>
                <div class="icon">
                    <i class="fas fa-minus-circle"></i>
                </div>
            </div>
        </div>
    
        </div>
    </div>
  
</div>
@endsection

