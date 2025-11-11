@extends('super_admin.backend_layout.app')

@section('title', 'Crypto 2D Lucky Number')

@section('lucky-number-c2d-active', 'active')

@section('content')
    <div class="d-flex flex-wrap">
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
                    <input type="text" name="bet_date" class="form-control form-control-sm date"
                        value="{{ request()->date ?? date('Y-m-d') }}">
                </div>
            </div>
        </div>
    </div>
    <div class="card card-dark card-outline">
        <div class="card-body">
            <div class="row mt-3">
                <div class="col-12">
                    <div class="table-responsive">
                        <table id="data_table" class="table table-striped table-sm">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Crypto 2D</th>
                                    <th scope="col">Section</th>
                                    <th scope="col">Date</th>
                                    {{-- <th scope="col">Action</th> --}}
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($lucky_numbers as $item)
                                    <tr>
                                        <td></td>
                                        <td>{{ $item->lucky_number }}</td>
                                        <td>{{ $item->section }}</td>
                                        <td>{{ date('Y-m-d', strtotime($item->create_date)) }}</td>
                                        {{-- <td>
                                            @if ($item->approve == 0)
                                                <button class="btn btn-info btn-sm" data-toggle="modal"
                                                    data-target="#modal-default-{{ $item->id }}"><i
                                                        class="fa fa-solid fa-pen"></i></button>
                                            @else
                                                <p class="badge badge-info">done</p>
                                            @endif
                                        </td> --}}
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
        //Date range picker
        $(function() {
            $('input[name="bet_date"]').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true,
                minYear: 1901,
                locale: {
                    format: 'YYYY/MM/DD'
                },
                maxYear: parseInt(moment().format('YYYY'), 11)
            }, function(start, end, label) {});
        });

        //Filter data
        $('.date').on('apply.daterangepicker', function(ev, picker) {
            var date = $('.date').val();
            history.pushState(null, '', '?date=' + date)
            window.location.reload()
        });

        $('.reload').click(function() {
            window.location = '/super_admin/lucky_number_c2d';
        });
    </script>
@endsection
