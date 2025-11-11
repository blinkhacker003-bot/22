@extends('super_admin.backend_layout.app')

@section('title', 'CashIn')

@section('cashin-active', 'active')

@section('content')
<div class="d-flex flex-wrap">
    <div class="p-2">
        <button class="btn btn-info btn-sm reload" title="refresh"><i class="nav-icon fas fa-retweet"></i></button>
    </div>
    <div class="p-2">
        <div id="reportrange">
            <i class="fa fa-calendar"></i>&nbsp;
            <span></span> <i class="fa fa-caret-down"></i>
        </div>
    </div>
    <div class="p-2">
        <div class="form-group">
            <div class="input-group">
                <select class="form-control select2 status">
                    <option value=""  @if ( '' == request()->status) selected @endif>All</option>
                    <option value="Approve" @if ( 'Approve' == request()->status) selected @endif>Approve</option>
                    <option value="Pending" @if ( 'Pending' == request()->status) selected @endif>Pending</option>
                    <option value="Reject" @if ( 'Reject' == request()->status) selected @endif>Reject</option>
                </select>
            </div>
        </div>
    </div>
    <div class="p-2">
        <div class="form-group">
            <div class="input-group">
                <select class="form-control select2 payment">
                    <option value=" ">All</option>
                    @foreach ($payments as $item)
                        <option value="{{ $item->payment_id }}" @if ( $item->payment_id == request()->payment) selected @endif>{{ $item->payment_method->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="p-2">
        @if(request()->promo == 'promo')
            <button type="button" class="btn-sm btn btn-warning promo promo_remove" value="{{ request()->promo }}">Promotion</button>
        @else
            <button type="button" class="btn-sm btn btn-outline-warning promo promo_add" value="{{ request()->promo }}">Promotion</button>
        @endif
    </div>
    <div class="p-2">
        <div class="btn btn-sm btn-success">
        Total Amount <span class="badge badge-light">{{ number_format($cash_ins->sum('amount')) }}</span>
        </div>
    </div>
</div><br>
<div class="card card-dark card-outline">
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="table-responsive">
                    <table id="data_table_super_admin" class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>User Name</th>
                                <th>Payment</th>
                                <th>Account Number</th>
                                <th>Account Name</th>
                                <th>Holder Phone</th>
                                <th>Transaction ID</th>
                                <th>Status</th>
                                <th>Old Amount</th>
                                <th>Amount</th>
                                <th>Total Amount</th>
                                <th>Time</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cash_ins as $key=>$cash_in)
                                <tr>
                                    <td>{{ $key+1 }}</td>
                                    <td>{{ $cash_in->user->name ?? '-' }}</td>
                                    <td>{{ $cash_in->payment_method->name }}</td>
                                    <td>{{ $cash_in->user_phone ?? '-' }}</td>
                                    <td>{{ $cash_in->account_name ?? '-' }}</td>
                                    <td>{{ $cash_in->holder_phone ?? '-' }}</td>
                                    <td>{{ $cash_in->transaction_id ?? $cash_in->voucher_code ?? "-" }}</td>
                                    <td>
                                        <small class="badge
                                            @if($cash_in->status == "Approve")
                                                badge-success
                                            @elseif($cash_in->status == "Reject")
                                                badge-danger
                                            @else
                                                badge-warning
                                            @endif
                                        ">
                                            {{ $cash_in->status }}
                                        </small>
                                    </td>
                                    <td>{{ number_format($cash_in->old_amount ?? '0.00') }}</td>
                                    <td>
                                        <span class="text-success font-weight-bold">{{ number_format($cash_in->amount ?? '0.00') }}</span>
                                        <br>
                                        @if($cash_in->promo_id)
                                            <small class="badge badge-warning">{{ $cash_in->promo_percent.' %' }} promo</small>
                                        @endif
                                    </td>
                                    <td>{{ number_format($cash_in->old_amount + $cash_in->amount) }}</td>
                                    <td>{{ $cash_in->created_at->format('d.m.Y h:i A') }}</td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-success" @if($cash_in->status == 'Approve' || $cash_in->status == 'Reject') disabled @endif data-toggle="modal" data-target="#approveModal{{ $cash_in->id }}"><i class="fa fa-check" aria-hidden="true"></i></button>
                                        <button type="button" class="btn btn-sm btn-danger" @if($cash_in->status == 'Approve' || $cash_in->status == 'Reject') disabled @endif data-toggle="modal" data-target="#rejectModal{{ $cash_in->id }}"><i class="fa fa-times" aria-hidden="true"></i></button>
                                    </td>
                                </tr>
                                <!-- Approve Modal -->
                                <div class="modal fade" id="approveModal{{ $cash_in->id }}" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="approveModalLabel">Approve Confirm</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="{{ route('cashin.confirm', $cash_in->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="user_id" value="{{ $cash_in->user_id }}">
                                                    <input type="hidden" name="amount" value="{{ $cash_in->amount }}">
                                                    <span class="text-danger"><i class="fas fa-exclamation-circle"></i> ဤလုပ်ဆောင်ချက်သည် နောက်ပြန်ဆုတ်လို့မရပါ။</span>
                                                    <div class="form-group mt-3">
                                                        <label class="form-label">Password <span class="text-danger">*</span></label>
                                                        <input type="password" name="cashin_password" class="form-control" required placeholder="Enter Admin Password">
                                                    </div>
                                                    <div class="float-right">
                                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary">Confirm</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Reject Modal -->
                                <div class="modal fade" id="rejectModal{{ $cash_in->id }}" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="rejectModalLabel">Reject Confirm</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="{{ route('cashin.reject', $cash_in->id) }}" method="POST">
                                                    @csrf
                                                    <span class="text-danger"><i class="fas fa-exclamation-circle"></i> ဤလုပ်ဆောင်ချက်သည် နောက်ပြန်ဆုတ်လို့မရပါ။</span>
                                                    <div class="form-group mt-3">
                                                        <label class="form-label">Password <span class="text-danger">*</span></label>
                                                        <input type="password" name="reject_password" class="form-control" required placeholder="Enter Admin Password">
                                                    </div>
                                                    <div class="form-group mt-3">
                                                        <label class="form-label">Message <span class="text-muted">(Optional)</span></label>
                                                        <textarea name="message" cols="30" rows="5" class="form-control" placeholder="Enter Reason Message"></textarea>
                                                    </div>
                                                    <div class="float-right">
                                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary">Confirm</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
    <script>

        $(function() {

            var urlParams = new URLSearchParams(window.location.search);
            //calendar
            if(urlParams.has('start_date')){
                var start = moment(urlParams.get('start_date'));
                var end = moment(urlParams.get('end_date'));
            }else{
                var start = moment();
                var end = moment();
            }

            function cb(start, end) {
                $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
            }

            $('#reportrange').daterangepicker({
                startDate: start,
                endDate: end,
                ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                }
            }, cb);

            cb(start, end);

            //calendar

            //refresh
            $('.reload').click(function(){
                window.location = 'cash-in';
            });

            //by date daily filter
            $('#reportrange').on('apply.daterangepicker', function(ev, picker) {
                var status = $('.status').val();
                var startDate = $('#reportrange').data('daterangepicker').startDate;
                var endDate = $('#reportrange').data('daterangepicker').endDate;
                var start = startDate.format('YYYY-MM-DD');
                var end = endDate.format('YYYY-MM-DD');
                var promo = $('.promo').val();
                var payment = $('.payment').val();
                history.pushState(null, '', '?start_date='+start+'&end_date='+end+'&status='+status+'&promo='+promo+'&payment='+payment)
                window.location.reload()
            });

            //Filter
            $('.status').change(function() {
                var status = $('.status').val();
                var startDate = $('#reportrange').data('daterangepicker').startDate;
                var endDate = $('#reportrange').data('daterangepicker').endDate;
                var start = startDate.format('YYYY-MM-DD');
                var end = endDate.format('YYYY-MM-DD');
                var promo = $('.promo').val();
                var payment = $('.payment').val();
                history.pushState(null, '', '?start_date='+start+'&end_date='+end+'&status='+status+'&promo='+promo+'&payment='+payment)
                window.location.reload()
            });

            //Promo Filter
            $('.promo_add').click(function(){
                var status = $('.status').val();
                var startDate = $('#reportrange').data('daterangepicker').startDate;
                var endDate = $('#reportrange').data('daterangepicker').endDate;
                var start = startDate.format('YYYY-MM-DD');
                var end = endDate.format('YYYY-MM-DD');
                var promo = 'promo';
                var payment = $('.payment').val();
                history.pushState(null, '', '?start_date='+start+'&end_date='+end+'&status='+status+'&promo='+promo+'&payment='+payment)
                window.location.reload()
            });

            $('.promo_remove').click(function(){
                var status = $('.status').val();
                var startDate = $('#reportrange').data('daterangepicker').startDate;
                var endDate = $('#reportrange').data('daterangepicker').endDate;
                var start = startDate.format('YYYY-MM-DD');
                var end = endDate.format('YYYY-MM-DD');
                var promo = '';
                var payment = $('.payment').val();
                history.pushState(null, '', '?start_date='+start+'&end_date='+end+'&status='+status+'&promo='+promo+'&payment='+payment)
                window.location.reload()
            });

            $('.payment').change(function(){
                var status = $('.status').val();
                var startDate = $('#reportrange').data('daterangepicker').startDate;
                var endDate = $('#reportrange').data('daterangepicker').endDate;
                var start = startDate.format('YYYY-MM-DD');
                var end = endDate.format('YYYY-MM-DD');
                var promo = $('.promo').val();
                var payment = $('.payment').val();
                history.pushState(null, '', '?start_date='+start+'&end_date='+end+'&status='+status+'&promo='+promo+'&payment='+payment)
                window.location.reload()
            });
        });

    </script>
@endsection
