@extends('super_admin.backend_layout.app')

@section('title', 'Create 2D Lucky Number')

@section('lucky-number-2d-active', 'active')

@section('content')
    <a href="{{ url('/super_admin/lucky_number') }}" title="Back"><button class="btn btn-default btn-sm"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</button></a>
    <br />
    <br />
    <div class="card card-dark card-outline">
        <div class="card-body">
            <div class="d-flex justify-content-center">
                <div id="time" class="mt-2 pl-3"></div>
            </div>
            <div class="row mt-3">
                <div class="col-12">
                    <div class="row">
                        @foreach($customs as $custom)
                        <div class="col-md-2">
                            <div class="form-group">
                                <button class="btn btn-dark" disabled>{{ $custom->record_time }}</button>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <input type="text" id="twod_{{ $custom->id }}" class="form-control" value={{ $custom->twod_number }}>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="button" id="{{ $custom->id }}" class="btn btn-dark add-modal btn-block">Create</button>
                        </div>

                        @endforeach
                    </div>
                </div>
            </div>
            <div class="container mt-5" id="warningclose">
                <h1 class="text mt-2">Close Panel In Weekend. Number can't be add manually.</h1>
            </div>
        </div>
    </div>


@endsection
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ asset('../js/luckynumber.js') }}"></script>
{{-- {!! JsValidator::formRequest('App\Http\Requests\LuckyNumberRequest') !!} --}}
@endsection
