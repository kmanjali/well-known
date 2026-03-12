<x-admin-header />

<h1 class="h3 mb-3">All Orders</h1>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <table class="table table-striped table-bordered table-hover dataTable" cellspacing="0" width="100%" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Payment</th>
                            <th>Payment ID</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>View</th>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@include('scripts.script_datatable')

<script type="text/javascript">
    $(document).ready(function() {
    $('.dataTable').DataTable( {
          processing: true,
          serverSide: true,
          ajax: "{{ route('orders.index') }}",
          columns: [
{data: 'order_id', name: 'order_id'},
{data: 'name', name: 'name'},
{data: 'email', name: 'email'},
{data: 'phone', name: 'phone'},
{data: 'payment', name: 'payment'},
{data: 'payment_id', name: 'payment_id'},
{data: 'status', name: 'status'},
{data: 'date', name: 'date'},
{data: 'action', name: 'action', orderable: false, searchable: false},
          ]
      });
      
    });
  </script>

<x-admin-footer />