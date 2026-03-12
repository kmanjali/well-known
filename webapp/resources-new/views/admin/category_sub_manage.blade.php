<x-admin-header />
@include('scripts.script_datatable')

<h1 class="h3 mb-3">Manage Sub Categories</h1>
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
                            <th>Sub Category</th>
                            <th>Parent Category</th>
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

<script type="text/javascript">
    $(document).ready(function() {
    $('.dataTable').DataTable( {
          processing: true,
          serverSide: true,
          ajax: "{{ route('dashboard.subcategories') }}",
          columns: [
{data: 'sub_category', name: 'sub_category'},
{data: 'category', name: 'category'},
{data: 'date', name: 'date'},
{data: 'action', name: 'action', orderable: false, searchable: false},
          ]
      });
      
    });
  </script>
  <script>
    function deletecategory(id){
      if(confirm('Are you sure you want to delete this category?')){
      }else{
          return false;
      }

      $("#overlay").fadeIn(300);
      $.ajax({
         type:'POST',
         url:"{{ route('category_delete.post') }}",
         data:{_token: "{{ csrf_token() }}",id:id},
         dataType:'json',
         success:function(data){
          
          $("#overlay").fadeOut(300);
          
          if(data.exist){
              createAlert('Opps!','Enable to delete','BECAUSE this category has sub categories.','danger',true,false,'alert_messages');
          }else if(data.success){
            createAlert('','Success!','Category has been deleted successfully.','success',true,false,'alert_messages');
            $('.dataTable').DataTable().ajax.reload();
          }else{
            createAlert('Opps!','Something went wrong','Failed to delete category.','danger',true,false,'alert_messages');
          }
         }
      });
    }
</script>
<x-admin-footer />