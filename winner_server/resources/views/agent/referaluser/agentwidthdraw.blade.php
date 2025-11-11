@extends('agent.backend_layout.app')

@section('title', 'agent widthdraw')

@section('agentwidthdraw-active', 'active')

@section('content')
    <a href="{{ url('/agent/createwidthdraw') }}" class="btn btn-dark btn-sm" title="make widthdraw">
        <i class="fa fa-plus" aria-hidden="true"></i> Make Widthdraw
    </a>
    <div class="d-flex">
        <div class="p-2">
            <button class="btn btn-info btn-sm reload" title="refresh"><i class="nav-icon fas fa-retweet"></i></button>
        </div>
        <div class="p-2">
            <div id="reportrange">
                <i class="fa fa-calendar"></i>&nbsp;
                <span></span> <i class="fa fa-caret-down"></i>
            </div>
        </div>
        
    </div><br>
    <div class="card card-dark card-outline">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        <table id="data_table_super_admin" class="table table-bordered table-striped table-sm">
                            <thead>
                                <tr>
                                    <th>
                                        id
                                    </th>
                                    <th>
                                        name
                                    </th>
        
                                    <th>
                                        phone
                                    </th>
                                    <th>
                                        payment_method
                                    </th>
                                    <th>
                                        amount
                                    </th>
                                        <th>
                                            date
                                    </th>
                                    <th>
                                        old_amount
                                    </th>
                                    <th>
                                        status
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($agentwidthdraws as $key=>$agentwidthdraw)
                                    <tr>
                                        <td>{{ $key+1 }}</td>
                                        <td>{{ $agentwidthdraw->account_name ?? '-' }}</td>
                                        <td>{{ $agentwidthdraw->user_phone ?? '-' }}</td>
                                        <td>{{ $agentwidthdraw->payment_method->name ?? '-' }}</td>
                                        <td>{{ $agentwidthdraw->amount ?? '-' }}</td>
                                        <td>{{ $agentwidthdraw->created_at ?? '-' }}</td>
                                        <td>{{ $agentwidthdraw->old_amount ?? '-' }}</td>
                                        <td><small class="badge
                                            @if($agentwidthdraw->status == "Approve")
                                                badge-success
                                            @elseif($agentwidthdraw->status == "Reject")
                                                badge-danger
                                            @else
                                                badge-warning
                                            @endif
                                        ">
                                            {{ $agentwidthdraw->status }}
                                        </small></td>
                                        
                                       
                                    </tr>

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
                window.location = '/agent/agentwidthdraw';
            });

            //by date daily filter
            $('#reportrange').on('apply.daterangepicker', function(ev, picker) {
                var status = $('.status').val();
                var startDate = $('#reportrange').data('daterangepicker').startDate;
                var endDate = $('#reportrange').data('daterangepicker').endDate;
                var start = startDate.format('YYYY-MM-DD');
                var end = endDate.format('YYYY-MM-DD');
                var payment = $('.payment').val();
                history.pushState(null, '', '?start_date='+start+'&end_date='+end+'&status='+status+'&payment='+payment)
                window.location.reload()
            });

       
        });

    </script>
@endsection

