@extends('super_admin.backend_layout.app')

@section('title', 'agent Detail')

@section('agent-active', 'active')

@section('content')
    <a href="{{url('/super_admin/agent')}}" title="Back"><button class="btn btn-warning btn-sm"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</button></a>
    <a href="{{ url('super_admin/agent/'.$agent->id.'/edit') }}" title="Edit"><button class="btn btn-dark btn-sm"><i class="fa fa-solid fa-pen"></i> Edit</button></a>
    <div class="row mt-3">
        <div class="col-md-8 offset-md-2">
            <!-- Widget: user widget style 2 -->
            <div class="card card-widget widget-user-2">
                <div class="widget-user-header bg-dark">
                    <div class="widget-user-image">
                        @if ($agent->image)
                            <img class="img-circle elevation-2" src="{{ asset($agent->image) }}">
                        @else
                        <img class="img-circle elevation-2" src="{{ asset('backend/avatar.png') }}">
                        @endif
                    </div>
                    <h3 class="widget-user-username">{{ $agent->name }}</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="callout">
                                <h5>Phone Number</h5>
                                <p>{{ $agent->phone }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="callout">
                                <h5>twodpercent</h5>
                                <p>{{$agent->twodpercent ?? 0}}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="callout">
                                <h5>threedpercent</h5>
                                <p>{{ $agent->threedpercent ?? 0 }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="callout">
                                <h5>cryptonpercent</h5>
                                <p>{{ $agent->cryptonpercent ?? 0 }}</p>
                            </div>
                        </div><div class="col-md-4">
                            <div class="callout">
                                <h5>City</h5>
                                <p>
                                    {{$agent->city->name}}
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="callout">
                                <h5>commission</h5>
                                <p>{{ $agent->commission  }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="callout">
                                <h5>Referral</h5>
                                <p class="copy_text">{{ $agent->referral ?? '-' }}</p>
                                <button title="Referral clipboard" onclick="copyTextClick()"><i class="far fa-clipboard"></i></button>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="callout">
                                <h5>refer_count</h5>
                                <p class="copy_text">{{ $agent->refer_count ?? '-' }}</p>
                               <a href="#">view list</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.widget-user -->
          </div>
    </div>
@endsection
