@extends('agent.backend_layout.app')

@section('title', 'referalagent Create')

@section('agentagent-active', 'active')
{{-- @dd($agent) --}}
@section('content')
    <a href="{{ url('/super_admin/agent') }}" title="Back"><button class="btn btn-default btn-sm"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</button></a>
    <br />
    <br />
    <div class="card card-dark card-outline">
        <div class="card-body">
            <div class="row mt-3">
                <div class="col-12">
                    <form method="POST" enctype="multipart/form-data" action="{{ url('agent/storewidthdraw/'.$agent->id) }}">
                        @csrf
                        <input type="hidden" name="agent_id" class="form-control form-control-sm" value="{{ $agent->id }}" >
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="name">လက်ခံမည်သူနာမည်</label>
                                    <input type="text" name="name" class="form-control form-control-sm" value="{{ $agent->name }}" >
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="holder_name">လက်ခံမည် ဖုန်းနံပါတ်</label>
                                    <input type="text" name="phone" class="form-control form-control-sm" value="{{ $agent->phone }}" >
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="amount">Amount<span class="text-danger">*</span></label>
                                    <input type="number" class="form-control form-control-sm" name="amount"  max={{$agent->commission}} placeholder="Enter Amount">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="amount">password<span class="text-danger">*</span></label>
                                    <input type="password" class="form-control form-control-sm" name="password"  required placeholder="Enter password">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Payment<span class="text-danger">*</span></label>
                                    <select name="payment_id" class="form-control select2">
                                        @foreach ($payments as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-dark">Create</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

