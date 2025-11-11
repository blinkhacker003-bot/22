@extends('super_admin.backend_layout.app')

@section('title', 'Player List')

@section('player-list-active', 'active')

@section('content')
    <a href="{{ url('game/claim_refer_game_history') }}" class="btn btn-success btn-sm mb-3">Claim Game Referral History</a>
    <div class="card card-dark card-outline">
        <div class="card-body">
            <div class="row mt-3">
                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table table-striped table-sm player-list-data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Username</th>
                                    <th>User ID</th>
                                    <th>Balance</th>
                                    <th>Game Balance</th>
                                    <th>Promo Turnover</th>
                                    <th>Game Referral</th>
                                    <th>Register Date</th>
                                </tr>
                            </thead>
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
            let dtOverrideGlobals = {
                processing: true,
                serverSide: true,
                retrieve: true,
                aaSorting: [],
                ajax: "{{ url('game/player_list') }}",
                order: [
                    [1, 'desc']
                ],
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'index'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'user_code',
                        name: 'user_code'
                    },
                    {
                        data: 'balance',
                        name: 'balance'
                    },
                    {
                        data: 'game_balance',
                        name: 'game_balance'
                    },
                    {
                        data: "turnover",
                        name: "turnover"
                    },
                    {
                        data: "game_refer_amt",
                        name: "game_refer_amt"
                    },
                    {
                        data: "created_at",
                        name: "created_at"
                    }
                ],
                pageLength: 50,
            };
            $('.player-list-data-table').DataTable(dtOverrideGlobals);
        });
    </script>
@endsection
