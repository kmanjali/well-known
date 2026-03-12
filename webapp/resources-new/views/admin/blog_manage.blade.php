<x-admin-header />
@include('scripts.script_datatable')

<h1 class="h3 mb-3">Manage Blog</h1>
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
                            <th>Blog Title</th>
                            <th>Category</th>
                            <th>Author</th>
                            <th>Meta Title</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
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
          ajax: "{{ route('dashboard.blogmanage') }}",
          columns: [
{data: 'title', name: 'title'},
{data: 'category', name: 'category'},
{data: 'author', name: 'author'},
{data: 'meta_title', name: 'meta_title'},
{data: 'date', name: 'date'},
{data: 'action', name: 'action', orderable: false, searchable: false},
          ]
      });
      
    });
  </script>
  <script>
    function deleteblog(id, image){
      
          if(confirm('Are you sure you want to DELETE this product')){
            
          }else{
              return false;
          }
  
      $("#overlay").fadeIn(300);
          $.ajax({
             type:'POST',
             url:"{{ route('blogdelete.post') }}",
             data:{_token: "{{ csrf_token() }}",id:id,image:image},
             dataType:'json',
             success:function(data){
              
              $("#overlay").fadeOut(300);
              
              if(data.success){
                  alert('Blog has been deleted successfully.');
                $('.dataTable').DataTable().ajax.reload();
              }
             }
          });
  }
  </script>
<x-admin-footer />