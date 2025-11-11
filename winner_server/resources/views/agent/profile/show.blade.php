@extends('agent.backend_layout.app')

@section('title', 'Profile')

@section('dashboard-active', 'active')

{{-- @dd($profile); --}}
@section('content')
    <a href="{{ url('agent/profile/'.$profile->id.'/edit') }}" title="Edit"><button class="btn btn-dark btn-sm"><i class="fa fa-solid fa-pen"></i> Edit</button></a>
    <div class="row mt-3">
        <div class="col-md-8 offset-md-2">
            <!-- Widget: agent widget style 2 -->
            <div class="card card-widget widget-agent-2">
              <div class="widget-agent-header bg-dark">
                <div class="widget-agent-image">
                    @if ($profile->image)
                        <img class="img-circle elevation-2" src="{{ asset($profile->image) }}">
                    @else
                    <img class="img-circle elevation-2" src="{{ asset('backend/avatar.png') }}" width='100px' height='100px'>
                    @endif
                </div>
                <h3 class="widget-agent-agentname">{{ $profile->name }}</h3>
              </div>
              <div class="card-footer p-0">
                <ul class="nav flex-column">
                  <li class="nav-item">
                    <a class="nav-link">
                        {{ $profile->phone }} <span class="float-right badge bg-primary">Phone</span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link">
                        agent <span class="float-right badge bg-primary">Role</span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link">
                      twodpercent <span class="float-right badge bg-primary">{{$profile->twodpercent}}</span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link">
                      threedpercent <span class="float-right badge bg-primary">{{$profile->threedpercent}}</span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link">
                      cryptonpercent <span class="float-right badge bg-primary">{{$profile->cryptonpercent}}</span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link">
                      Referral <span class="float-right badge bg-primary">{{$profile->referral}}</span>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
            <!-- /.widget-agent -->
          </div>
    </div>
@endsection
