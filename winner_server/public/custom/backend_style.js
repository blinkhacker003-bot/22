$(document).ready(function () {

    //Ajax start
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Initialize Select2 Elements
    $('.select2').select2()

    // Initialize Select2 Elements
    $('.select2bs4').select2({
        theme: 'bootstrap4'
    })

    // SummerNote
    $('#summernote').summernote({
        height: 300,
    });

    $('#summernoteNoImage').summernote({
        height: 200,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'clear']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'video']],
            ['view', ['fullscreen', 'help']],
        ]
    });

    // Delete Alert
    $('.deleteBtn').click(function () {
        var data_id = $(this).attr("data-id");
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $("#postBtn" + data_id).submit();
            }
        })
    });

    // Confirm Alert
    $('.confirmBtn').click(function () {
        var data_id = $(this).attr("data-id");
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'success',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, confim it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $("#postBtn" + data_id).submit();
            }
        })
    });

    // Status Switch Page Reload
    // $('.toggle-class').change(function() {
    //     var status = $(this).prop('checked') == true ? 1 : 0;
    //     var item_id = $(this).data('id');
    //     if(status == 0){
    //             $('.offBtn'+item_id).attr( "name", "status" );
    //     }else{
    //             $('.onBtn'+item_id).attr( "name", "status" );
    //     }
    //     $("#switchForm"+ item_id).submit();
    // });

    // DataTable
    $('#data_table_super_admin').DataTable({
        "info": false,
    });
    $('#data_table_senior_agent').DataTable({
        "info": false
    });
    $('#data_table_master_agent').DataTable({
        "info": false
    });
    $('#data_table_agent').DataTable({
        "info": false
    });

    // Datatable for id correct increasement
    var data_table = $('#data_table').DataTable({
        "info": false,
        // "searching": false,
        "columnDefs": [{
            "searchable": false,
            "orderable": false,
            "targets": 0
        }],
    });

    data_table.on('order.dt search.dt', function () {
        data_table.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
            cell.innerHTML = i + 1;
        });
    }).draw();

    var t = $('#data_table_custom').DataTable({
        "info": false,
        "columnDefs": [{
            "searchable": false,
            "orderable": false,
            "targets": 0
        }],
    });

    t.on('order.dt search.dt', function () {
        t.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
            cell.innerHTML = i + 1;
        });
    }).draw();

    var t = $('#data_table_auto').DataTable({
        "info": false,
        "columnDefs": [{
            "searchable": false,
            "orderable": false,
            "targets": 0
        }],
    });

    t.on('order.dt search.dt', function () {
        t.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
            cell.innerHTML = i + 1;
        });
    }).draw();

    //custom 1, custom 2 and auto 1
    var t = $('#data_table_custom_1').DataTable({
        "info": false,
        "columnDefs": [{
            "searchable": false,
            "orderable": false,
            "targets": 0
        }],
    });

    t.on('order.dt search.dt', function () {
        t.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
            cell.innerHTML = i + 1;
        });
    }).draw();

    var t = $('#data_table_custom_2').DataTable({
        "info": false,
        "columnDefs": [{
            "searchable": false,
            "orderable": false,
            "targets": 0
        }],
    });

    t.on('order.dt search.dt', function () {
        t.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
            cell.innerHTML = i + 1;
        });
    }).draw();

    var t = $('#data_table_auto_1').DataTable({
        "info": false,
        "columnDefs": [{
            "searchable": false,
            "orderable": false,
            "targets": 0
        }],
    });

    t.on('order.dt search.dt', function () {
        t.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
            cell.innerHTML = i + 1;
        });
    }).draw();

    // Datatable for pdf,print and excel
    $("#datatable_1").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "buttons": ["excel", "pdf", "print"],
        "columnDefs": [{
            "searchable": false,
            "orderable": false,
            "targets": 0
        }],
        "order": [[1, 'asc']]
    }).buttons().container().appendTo('#datatable_1_wrapper .col-md-6:eq(0)');

    // Phone Number Field Check
    $("#check_phone").change(function () {
        $('#check_phone').attr("name", "phone");
    });

    //Timepicker
    $('#timepicker').datetimepicker({
        format: 'LT'
    })

    //Date picker
    $('#reservationdate').datetimepicker({
        format: 'L'
    });

    //Date range picker
    $('#reservation').daterangepicker()

    //Role select
    $('.role_select').change(function () {
        Swal.fire(
            'Are U Sure?',
            'That role will not be edit after you create notification!',
        )
    });

    //Update time
    var number = parseInt($('#update_time').text(), 10) || 0;

    var interval = setInterval(function () {
        $('#update_time').text(number++);
        if (number > 100000) {
            clearInterval(interval);
        }
    }, 1000);

})

//Copy text click
function copyTextClick() {
    var copyText = $('.copy_text').text();
    navigator.clipboard.writeText(copyText);
}

function noti_count(type) {
    $.ajax({
        method: 'GET',
        url: location.protocol + "//" + location.host + '/super_admin/notification',
        success: function (res) {
            let data = res?.data;
            $(`#${type}`).html(data?.[type]);
        }
    });
}


