


    <div class="btn-group">
        <button type="button" class="btn btn-info btn-sm dropdown-toggle"
            data-toggle="dropdown" aria-haspopup="true"
            aria-expanded="false">
            <i class="fas fa-tasks"></i>
        </button>
        <div class="dropdown-menu">
            <div class="d-flex justify-content-center">
                <div class="p-2">
                    <a href="{{ url('/super_admin/user/' . $row->id) }}"
                        title="View"><button
                            class="btn btn-info btn-sm"><i
                                class="fa fa-eye"></i></button></a>
                </div>
                <div class="p-2">
                    <a href="{{ url('super_admin/user/' . $row->id . '/edit') }}"
                        title="Edit"><button
                            class="btn btn-primary btn-sm"><i
                                class="fa fa-solid fa-pen"></i></button></a>
                </div>
              
            </div>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item"
                href="{{ url('/super_admin/cash_in/' . $row->id) }}">Cash
                In</a>
            <a class="dropdown-item"
                href="{{ url('/super_admin/cash_out/' . $row->id) }}">Cash
                Out</a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item"
                href="{{ url('/super_admin/cash_in_history/' . $row->id) }}">Cash
                In History</a>
            <a class="dropdown-item"
                href="{{ url('/super_admin/cash_out_history/' . $row->id) }}">Cash
                Out History</a>
        </div>
    </div>
