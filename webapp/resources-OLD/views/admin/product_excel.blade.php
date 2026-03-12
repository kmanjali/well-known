<x-admin-header />

<div class="row">
    <div class="col-6">
        <h1 class="h3 mb-3">Import Product</h1>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body">
                <form action="{{ route('product_import') }}" id="excel_formm" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <input type="file" name="file" id="excel" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <button class="btn btn-primary" type="submit">Import Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-6">
        <h1 class="h3 mb-3">Export Product</h1>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body">
                <a href="{{ route('product_export') }}" class="btn btn-primary"><i class="fa fa-download" aria-hidden="true"></i> Export</a>
            </div>
        </div>
    </div>
    <div class="col-12">
        <h1 class="h3 mb-3">Import Format</h1>
        <div class="alert alert-warning">
            Excel column <strong>NAME</strong> and <strong>ORDER</strong> of Comumns must be same as given in below table.
        </div>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body">
                
                <table class="table">
                    <tr>
                        <th>Product</th>
                        <th>Model</th>
                        <th>Price</th>
                        <th>Sale Price</th>
                        <th>Quantity</th>
                        <th>Tax</th>
                        <th>Short Description</th>
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">    
    $("#excel_form").submit(function(e){
  
        e.preventDefault();
  
        let formData = new FormData(this);
        $('#excel').text('');
        
        $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('product_import') }}",	
           data:{_token: "{{ csrf_token() }}",formData:formData},
           contentType: false,
           processData: false,
           dataType:'json',
           success:function(data){
            $("#overlay").fadeOut(300);
             if(data.success){
                createAlert('','Success!','Excel file has been imported.','success',true,false,'alert_messages');
             }
           }
        });
  
    });
  </script>

@if(session()->has('import_success'))
    <script type="text/javascript">    
        $(document).ready(function(e){
            createAlert('','Success!','Excel data has been imported.','success',true,false,'alert_messages');
        });
</script>
@endif

<x-admin-footer />