<x-admin-header />
@include('scripts.script_datatable')

<h1 class="h3 mb-3">Manage Page</h1>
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
                            <th>Page Title</th>
                            <th>Page slug</th>
                            <th>Last Updated</th>
                            <th>Action</th>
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
          ajax: "{{ route('dashboard.pagemanage') }}",
          columns: [
{data: 'title', name: 'title'},
{data: 'slug', name: 'slug'},
{data: 'date', name: 'date'},
{data: 'action', name: 'action', orderable: false, searchable: false},
          ]
      });

    });
  </script>
  <script>
    function deletepage(id, image){

          if(confirm('Are you sure you want to DELETE this page')){

          }else{
              return false;
          }

      $("#overlay").fadeIn(300);
          $.ajax({
             type:'POST',
             url:"{{ route('page_delete.post') }}",
             data:{_token: "{{ csrf_token() }}",id:id,image:image},
             dataType:'json',
             success:function(data){

              $("#overlay").fadeOut(300);

              if(data.success){
                  createAlert('','Success!','Blog has been deleted.','success',true,false,'alert_messages');
                $('.dataTable').DataTable().ajax.reload();
              }
             }
          });
  }
  </script>
<x-admin-footer />
