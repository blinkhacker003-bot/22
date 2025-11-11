@extends('super_admin.backend_layout.app')

@section('title', 'Agent')

@section('agent-active', 'active')

@section('content')
    <a href="{{ url('super_admin/agent/create') }}" class="btn btn-dark btn-sm" title="Add agent">
        <i class="fa fa-plus" aria-hidden="true"></i> Add Agent
    </a>
    <br>
    <br>
    <div class="card card-dark card-outline">
        <div class="card-body">
            <div class="row mt-3">
                <div class="col-12">
                    <div class="table-responsive">
                        <table id="data_table_super_admin" class="table table-bordered table-striped table-sm">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Image</th>
                                    <th>2dpercent</th>
                                    <th>3dpercent</th>
                                    <th>cryptonpercent</th>
                                    <th>city</th>
                                    <th>commission</th>
                                    <th>referral</th>
                                    <th>refer_count</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($agents as $n=>$item)
                                    <tr>
                                        <td>{{ $n+1 }}</td>
                                        <td>{{ $item->name ?? '-' }}</td>
                                        <td>{{ $item->phone ?? '-' }}</td>
                                        <td>
                                            @if ($item->image)
                                                <img src="{{ asset($item->image) }}" width="50" class="mt-1">
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $item->twodpercent ?? '-' }}</td>
                                        <td>{{ $item->threedpercent ?? '-' }}</td>
                                        <td>{{ $item->cryptonpercent ?? '-' }}</td>
                                        <td>{{ $item->city->name ?? '-' }}</td>
                                        <td>{{ $item->commission ?? '-' }}</td>
                                        <td>{{ $item->referral ?? '-' }}</td>
                                        <td>{{ $item->users->count() ?? '-' }}</td>

                                        <td>

                                            <div class="btn-group">
                                                <button type="button" class="btn btn-info btn-sm dropdown-toggle"
                                                    data-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false">
                                                    <i class="fas fa-tasks"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <div class="d-flex justify-content-center">
                                                        <div class="p-2">
                                                           
                                                       <a href="{{ url('super_admin/agent/'.$item->id) }}" title="View"> <button class="btn btn-info btn-sm"><i class="fa fa-eye"></i></button></a>
                                                        </div>
                                                        <div class="p-2">
                                                            <a href="{{ url('super_admin/agent/'.$item->id.'/edit') }}" title="Edit"><button class="btn btn-primary btn-sm"><i class="fa fa-solid fa-pen"></i></button></a>
                                                        </div>
                                                      
                                                    </div>
                                                    <div class="dropdown-divider"></div>
                                                  
                                                    <a class="dropdown-item"
                                                        href="{{ url('/super_admin/agent-cash-out/' . $item->id) }}">Cash
                                                        Out</a>
                                                    
                                                </div>
                                            </div>
                                        
                                           
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.card -->
    </div>
@endsection
