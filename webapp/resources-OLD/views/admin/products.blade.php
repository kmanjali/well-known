<x-admin-header />

<h1 class="h3 mb-3">All Product</h1>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body">
                <table class="table table-striped table-bordered table-hover dataTable" cellspacing="0" width="100%" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Product</th>
                            <th>Model</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Sale</th>
                            <th>Tax</th>
                            <th>Added on</th>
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
          ajax: "{{ route('dashboard.products') }}",
          columns: [
{data: 'image', name: 'image', orderable: false, searchable: false},
{data: 'product_name', name: 'product_name'},
{data: 'product_model', name: 'product_model'},
{data: 'category', name: 'category'},
{data: 'product_price', name: 'product_price'},
{data: 'product_sale_price', name: 'product_sale_price'},
{data: 'tax', name: 'tax'},
{data: 'date', name: 'date'},
{data: 'action', name: 'action', orderable: false, searchable: false},
          ]
      });
      
    });
  </script>

<x-admin-footer />