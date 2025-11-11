@extends('agent.backend_layout.app')

@section('title', 'agent Users')

@section('agentuser-active', 'active')

@section('content')
    <a href="{{ url('/agent/refrealuser/create/') }}" class="btn btn-dark btn-sm" title="Add New Account">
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
                                date
                            </th>
                            <th>
                                block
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
           
            let dtOverrideGlobals = {
                buttons: dtButtons,
                processing: true,
                serverSide: true,
                retrieve: true,
                aaSorting: [],
                ajax: "{{ url('agent/refrealuser') }}",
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
                        data: 'created_at',
                        name: 'date'
                    },
                    {
                        data: 'block',
                        name: 'block',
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


