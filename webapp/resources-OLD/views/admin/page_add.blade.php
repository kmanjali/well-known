<x-admin-header />

<h1 class="h3 mb-3">Add Page</h1>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body">
                <form action="" id="page-add" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Page Title</label>
                        <input type="text" id="page-title" class="form-control" id="page-title" placeholder="Type blog title here">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Page Description</label>
                        <textarea name="description" id="description"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="control-label">Featured Image</label>
                          <input type="file" id="featured_image" class="form-control">
                      </div>
                      <h5>Page Metas</h5>
                      <div class="mb-3">
                        <label class="form-label">Meta Title</label>
                        <input type="text" class="form-control" id="meta_title" placeholder="Type blog meta title here">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Meta Description</label>
                        <input type="text" class="form-control" id="meta_description" placeholder="Type blog meta discription here">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Meta Keywords</label>
                        <input type="text" class="form-control" id="meta_keywords" placeholder="Type blog meta keywords here">
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">Submit Blog</button>
                </form>
            </div>
        </div>
    </div>
  </div>

<script>
    $('#page-add').submit(function(e){
        e.preventDefault();

        //var page_description =tinyMCE.editors[$('#description').attr('id')].getContent();
        var page_description = CKEDITOR.instances["description"].getData();
        FormRequest = new FormData();
        FormRequest.append("title", $('#page-title').val());
        FormRequest.append("url", $('#slug').val());
        FormRequest.append("description", page_description);
        FormRequest.append("meta_title", $('#meta_title').val());
        FormRequest.append("meta_description", $('#meta_description').val());
        FormRequest.append("meta_keywords", $('#meta_keywords').val());
        FormRequest.append( 'featured_image', $( '#featured_image' )[0].files[0] );
        FormRequest.append("_token", "{{ csrf_token() }}");
        $("#overlay").fadeIn(300);

        $.ajax({
           type:'POST',
           url:"{{ route('page_add.post') }}",
           data:FormRequest,
           processData: false,
           contentType: false,
           dataType:'json',
           success:function(data){
            $("#overlay").fadeOut(300);

            if(data.required){
                createAlert('','Submission stopped','Please fill all required fields','danger',true,false,'alert_messages');
            }else if(data.success){
                $('#page-add').trigger('reset');
                CKEDITOR.instances["description"].setData('');
                createAlert('','Success!','Page has been submitted','success',true,true,'alert_messages');
             }else{
                createAlert('Opps!','Something went wrong','Page failed to submit.','danger',true,false,'alert_messages');
             }
           }
        });

    })
    </script>

@include('scripts.script_ckeditor')


<x-admin-footer />
