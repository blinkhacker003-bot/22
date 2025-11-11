@extends('super_admin.backend_layout.app')

@section('title', 'Super Admin Crypto 2D Dashboard')

@section('dashboard-crypto-2d-active', 'active')

@section('content')
    <div class="d-flex">
        <div class="p-2">
            <button class="btn btn-info btn-sm reload" title="refresh"><i class="nav-icon fas fa-retweet"></i></button>
        </div>
        <div class="p-2">
            <div class="form-group">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">
                            <i class="far fa-calendar-alt"></i>
                        </span>
                    </div>
                    <input type="text" name="dashboard_date" class="form-control form-control-sm date"
                        value="{{ request()->date ?? date('Y-m-d') }}">
                </div>
            </div>
        </div>
        <div class="ml-auto p-2 update_time">
            <div class="custom-control custom-radio">
                <input class="custom-control-input custom-control-input-info" type="radio" checked>
                <label for="customRadio4" class="custom-control-label">Updated <label id="update_time">0</label>s
                    ago</label>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <ul class="nav nav-tabs" id="account" role="tablist">
                @php $i = 1; @endphp
                @foreach ($sections as $item)
                    <li class="nav-item section" onclick="changeDate()"
                        value="{{ \Carbon\Carbon::createFromFormat('H:i:s', $item->time_section)->format('h:i A') }}">
                        <a class="nav-link li_section {{ $i == 1 ? 'active' : '' }}"
                            attr-section="{{ $item->time_section }}"
                            onclick="changeSection('{{ \Carbon\Carbon::createFromFormat('H:i:s', $item->time_section)->format('h:i A') }}')"
                            id="id-{{ $item->id }}-tab" data-toggle="pill" href="#id-{{ $item->id }}" role="tab"
                            aria-controls="id-{{ $item->id }}" aria-selected="false">
                            <h6>{{ \Carbon\Carbon::createFromFormat('H:i:s', $item->time_section)->format('h:i A') }}</h6>
                        </a>
                    </li>
                    @php $i++; @endphp
                @endforeach
                <li class="nav-item daily" onclick="changeDate()">
                    <a class="nav-link" id="daily-tab" data-toggle="pill" href="#daily" role="tab"
                        aria-controls="daily" aria-selected="true">
                        <h6>Daily</h6>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="tab-content" id="accountContent">
                @php $ii = 1; @endphp
                @foreach ($sections as $item)
                    <div class="tab-pane fade div_section {{ $ii == 1 ? 'active show' : '' }}"
                        id="id-{{ $item->id }}" role="tabpanel" aria-labelledby="id-{{ $item->id }}-tab">
                        <div class="row justify-content-center mt-3 clerance_div">
                            @php
                                $role_id = Auth::guard('super_admin')->user()->role_id;
                            @endphp
                            @if ($role_id == 1 || $role_id == 2)
                                <button type="button" class="mr-1 btn btn-danger clearance">
                                </button>
                                <button type="button" class="btn btn-outline-success refund">Refund</button>
                            @endif
                        </div>
                        <div class="row justify-content-center mt-3 all_bet"></div>
                    </div>
                    @php $ii++; @endphp
                @endforeach
                <div class="tab-pane fade" id="daily" role="tabpanel" aria-labelledby="daily-tab">
                    <div class="row justify-content-center mt-3 all_bet"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="row mb-5 mt-5">
        <div class="col-12">
            <h3 class="m-0">Over All Statistics</h3>
        </div>
    </div>
    {{-- Over All Statistics Card --}}
    <div id="over_all_amount">
    </div>
    <div class="row mb-5 mt-5">
        <div class="col-12">
            <h3 class="m-0">Bet Slips</h3>
        </div>
    </div>
    <div class="card card-dark card-outline">
        <div class="card-body">
            <div class="row mt-3">
                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table table-striped table-sm">
                            <thead>
                                <tr>
                                    <th>Username</th>
                                    <th>Section</th>
                                    <th>Total Amount</th>
                                    <th>Total Bet</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="bet_slip">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bet detail model --}}
    <div class="modal fade modal-number">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modal-head"></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row justify-content-center">
                        <div class="col-auto">
                            <table
                                class="table table-responsive table-striped table-borderless scrollable scrollbarbackgroundblue dashboard_scroll">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody class="betDetailData">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- clearance password model --}}
    <div class="modal fade modal-password">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Clearance Password</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="POST" enctype="multipart/form-data"
                        action="{{ url('super_admin/clearance_c2d_money') }}">
                        @csrf
                        <div class="form-group">
                            <input type="password" name="password" class="form-control" required>
                            <input type="hidden" name="section" class="pass_section">
                            <input type="hidden" name="date" class="pass_date">
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- refund password model --}}
    <div class="modal fade modal-refund">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Refund Password</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="POST" enctype="multipart/form-data" action="{{ url('super_admin/refund_money') }}">
                        @csrf
                        <div class="form-group">
                            <input type="password" name="password" class="form-control" required>
                            <input type="hidden" name="section" class="pass_section">
                            <input type="hidden" name="date" class="pass_date">
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


@endsection
@section('scripts')
    <script src="{{ asset('custom/dashboard_crypto_2d.js') }}"></script>
@endsection
