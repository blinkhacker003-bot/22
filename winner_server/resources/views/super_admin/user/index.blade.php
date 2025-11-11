@extends('super_admin.backend_layout.app')

@section('title', 'User')

@section('user-active', 'active')

@section('content')
    <a href="{{ url('/super_admin/user/create') }}" class="btn btn-dark btn-sm" title="Add New Account">
        <i class="fa fa-plus" aria-hidden="true"></i> Add User
    </a>
    <div class="row mt-3">
        <div class="col-12">
            <div class="table-responsive">
                <table class=" table table-bordered  datatable-superadmin-user">
                    <thead>
                        <tr>
                            <th width="10">

                            </th>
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
                                balance
                            </th>


                            <th>
                                image
                            </th>
                            <th>
                                agent_name
                            </th>

                            <th>
                                date
                            </th>
                            <th>
                                block
                            </th>
                            <th>
                                action
                            </th>

                        </tr>
                    </thead>
                </table>

            </div>
        </div>
    </div>

@endsection
@section('scripts')
    <script>
        $(function() {
            let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)
            @can('employee_delete')
                let deleteButtonTrans = '{{ trans('global.datatables.delete') }}';
                let deleteButton = {
                    text: deleteButtonTrans,
                    url: "{{ route('admin.employees.massDestroy') }}",
                    className: 'btn-danger',
                    action: function(e, dt, node, config) {
                        var ids = $.map(dt.rows({
                            selected: true
                        }).data(), function(entry) {
                            return entry.id
                        });
                        if (ids.length === 0) {
                            alert('{{ trans('global.datatables.zero_selected') }}')
                            return
                        }
                        if (confirm('{{ trans('global.areYouSure') }}')) {
                            $.ajax({
                                    headers: {
                                        'x-csrf-token': _token
                                    },
                                    method: 'POST',
                                    url: config.url,
                                    data: {
                                        ids: ids,
                                        _method: 'DELETE'
                                    }
                                })
                                .done(function() {
                                    location.reload()
                                })
                        }
                    }
                }
                dtButtons.push(deleteButton)
            @endcan
            let dtOverrideGlobals = {
                buttons: dtButtons,
                processing: true,
                serverSide: true,
                retrieve: true,
                aaSorting: [],
                ajax: "{{ url('super_admin/user') }}",
                columns: [{
                        data: 'placeholder',
                        name: 'placeholder'
                    },
                    {
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'phone',
                        name: 'phone'
                    },

                    {
                        data: 'balance',
                        name: 'balance'
                    },


                    {
                        data: 'image',
                        name: 'image',
                        sortable: false,
                        searchable: false
                    },

                    {
                        data: 'agent_name',
                        name: 'agent_name',
                        sortable: false,
                        searchable: false
                    },
                    {
                        data: 'created_at',
                        name: 'date',
                        sortable: false,
                        searchable: false

                    },
                    {
                        data: 'block',
                        name: 'block',
                        sortable: false,
                        searchable: false
                    },
                    {
                        data: 'actions',
                        name: 'action',
                        sortable: false,
                        searchable: false
                    },

                ],
                order: [
                    [1, 'desc']
                ],
                pageLength: 50,
            };
            $('.datatable-superadmin-user').DataTable(dtOverrideGlobals);
            $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
                $($.fn.dataTable.tables(true)).DataTable()
                    .columns.adjust();
            });
        });
    </script>
    <script>
        //user
        const toggleBlock = (id) => {
            var status = $(`.toggle-class_${id}`).prop('checked') == true ? 1 : 0;
            $.ajax({
                type: 'POST',
                url: '{{ url('super_admin/user/add_block') }}',
                data: {
                    id: id,
                    status: status
                },
                success: function(data) {
                    if (data.message == 1) {
                        toastr.error(data.name + ' has been blocked')
                    }
                    if (data.message == 0) {
                        toastr.success(data.name + ' has been unblocked')
                    }
                }
            });
        }

        //approve
        $('.confirmBtn2').click(function() {
            var data_id = $(this).attr("data-id");
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'success',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, approve it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $("#postBtn2" + data_id).submit();
                }
            })
        });

        //reject
        $('.deleteBtn1').click(function() {
            var data_id = $(this).attr("data-id");
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, reject it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $("#postBtn1" + data_id).submit();
                }
            })
        });

        //image click show photo
        $(function() {
            $(document).on('click', '[data-toggle="lightbox"]', function(event) {
                event.preventDefault();
                $(this).ekkoLightbox({
                    alwaysShowClose: true
                });
            });

            $('.btn[data-filter]').on('click', function() {
                $('.btn[data-filter]').removeClass('active');
                $(this).addClass('active');
            });
        })
    </script>
@endsection
