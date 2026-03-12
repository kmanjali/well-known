<x-admin-header />
@include('scripts.script_datatable')

<h1 class="h3 mb-3">Manage Meta</h1>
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
                            <th>Page Slug</th>
                            <th>Meta Title</th>
                            <th>Meta Description</th>
                            <th>Meta keywords</th>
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
          ajax: "{{ route('dashboard.metas') }}",
          columns: [
{data: 'page_slug', name: 'page_slug'},
{data: 'meta_title', name: 'meta_title'},
{data: 'meta_description', name: 'meta_description'},
{data: 'meta_keywords', name: 'meta_keywords'},
{data: 'date', name: 'date'},
{data: 'action', name: 'action', orderable: false, searchable: false},
          ]
      });
      
    });
  </script>
  <script>
    function deletemeta(id){
      if(confirm('Are you sure you want to delete this metas')){

      }else{
          return false;
      }
      $("#overlay").fadeIn(300);
      $.ajax({
         type:'POST',
         url:"{{ route('metadelete.post') }}",
         data:{_token: "{{ csrf_token() }}",id:id},
         dataType:'json',
         success:function(data){
          $("#overlay").fadeOut(300);
          if(data.success){
              createAlert('','Success!','Metas has been deleted','success',true,false,'alert_messages');
              $('.dataTable').DataTable().ajax.reload();
          }else{
              alert('Something went wrong. Could not delete meta!');
              createAlert('Opps!','Something went wrong','Could not delete metas','danger',true,false,'alert_messages');
          }

         }
      });
    }
</script>
<x-admin-footer />