@extends('super_admin.backend_layout.app')

@section('title', 'Cash In History')

@section('user-active', 'active')

@section('content')
    <a href="{{ url()->previous() }}" title="Back"><button class="btn btn-default btn-sm"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</button></a>
    <br />
    <br />
    <div class="card card-dark card-outline">
        <div class="card-body">
            <div class="row mt-3">
                <div class="col-12">
                    <div class="table-responsive">
                        <table id="datatable_1" class="table table-bordered table-striped table-sm">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>User Name</th>
                                    <th>Payment</th>
                                    <th>Account Number</th>
                                    <th>Account Name</th>
                                    <th>Transaction ID</th>
                                    <th>Status</th>
                                    <th>Old Amount</th>
                                    <th>Amount</th>
                                    <th>Total Amount</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cash_ins as $i=>$item)
                                    <tr>
                                        <td>{{ $i+1 }}</td>
                                        <td>{{ $item->user->name ?? '-' }}</td>
                                        <td>{{ $item->payment_method->name ?? '-' }}</td>
                                        <td>{{ $item->user_phone ?? '-' }}</td>
                                        <td>{{ $item->account_name ?? '-' }}</td>
                                        <td>{{ $item->transaction_id ?? '-' }}</td>
                                        <td>
                                            <span class="badge
                                                @if($item->status == "Approve")
                                                    badge-success
                                                @elseif($item->status == "Reject")
                                                    badge-danger
                                                @else
                                                    badge-warning
                                                @endif
                                            ">
                                                {{ $item->status }}
                                            </span>
                                        </td>
                                        <td>{{ number_format($item->old_amount ?? '0.00') }} MMK</td>
                                        <td><span class="text-success font-weight-bold">{{ number_format($item->amount ?? '0.00') }} MMK</span></td>
                                        <td>{{ number_format($item->old_amount + $item->amount) }} MMK</td>
                                        <td>{{ $item->created_at->format('d.m.Y h:i A') }}</td>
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
