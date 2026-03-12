<x-admin-header />

<h1 class="h3 mb-3">Manage Timeline</h1>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body">
                <div id="success"></div>
            <table class="table table-striped table-bordered table-hover dataTable" cellspacing="0" width="100%" style="width: 100%;">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Added on</th>
                        <th>Action</th>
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
          ajax: "{{ route('timeline.index') }}",
          columns: [
{data: 'image', name: 'image', orderable: false, searchable: false},
{data: 'title', name: 'title'},
{data: 'start', name: 'start'},
{data: 'end', name: 'end'},
{data: 'date', name: 'date'},
{data: 'action', name: 'action', orderable: false, searchable: false},
          ]
      });
      
    });
  </script>
  
  <script>
      function deletetimeline(id, image){
        if(confirm('Are you sure you want to delete this timeline?')){
        }else{
            return false;
        }

        $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('timeline_delete.post') }}",
           data:{_token: "{{ csrf_token() }}",id:id},
           dataType:'json',
           success:function(data){
            
            $("#overlay").fadeOut(300);
            if(data.success){
                createAlert('','Success!','Timeline has been deleted successfully.','success',true,false,'alert_messages');
                $('.dataTable').DataTable().ajax.reload();
            }else{
                createAlert('Opps!','Something went wrong','Failed to delete your selected timeline.','danger',true,false,'alert_messages');
            }

          }
        });
      }
  </script>

<x-admin-footer />