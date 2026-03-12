<x-admin-header />

<h1 class="h3 mb-3">Add Meta</h1>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body">

                <div id="success"></div>

                <form id="meta-form" class="form-horizontal" action="" method="POST">
                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Page Slug <span class="r">*</span></label>
                        <div class="col-sm-10">
                            <input class="form-control" type="text" id="slug" placeholder="Enter Page Slug (you can get it from page url)" required>
                            <div id="exist"></div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Meta Title <span class="r">*</span></label>
                        <div class="col-sm-10">
                            <input class="form-control" type="text" id="meta_title" placeholder="Enter Meta title for SEO" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Meta Description</label>
                        <div class="col-sm-10">
                            <textarea id="meta_description" class="form-control" rows="2" placeholder="Enter Meta description for SEO"></textarea>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Meta Keywords</label>
                        <div class="col-sm-10">
                            <textarea id="meta_keywords" class="form-control" rows="2" placeholder="Enter Meta keyword(s) for SEO"></textarea>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-sm-10 ml-sm-auto">
                            <button class="btn btn-info" type="submit">Submit</button>
                        </div>
                    </div>
                </form>
                <br>
                 <strong>Note:</strong> Do not add product metas from here. Product metas can be added on "Add Product" or "Manage Product" menu section. This section is only for menu pages of site.
            </div>
        </div>
    </div>
</div>
@include('scripts.script_image_upload')

<script type="text/javascript">
    $('#meta-form').submit(function(e){
            e.preventDefault();
    
            var slug = $('#slug').val();
            var meta_title = $('#meta_title').val();
            var meta_description = $('#meta_description').val();
            var meta_keywords = $('#meta_keywords').val();
      
            $("#overlay").fadeIn(300);
            $.ajax({
               type:'POST',
               url:"{{ route('metasadd.post') }}",
               data:{_token: "{{ csrf_token() }}",slug:slug,meta_title:meta_title,meta_description:meta_description,meta_keywords:meta_keywords},
               dataType:'json',
               success:function(data){
                
                $("#overlay").fadeOut(300);
                if(data.success){
                    createAlert('','Success!','SEO Metas has been added','success',true,false,'alert_messages');
                    $('#meta-form').trigger('reset');
                }else{
                    createAlert('Opps!','Something went wrong','Metas could not be added!','danger',true,false,'alert_messages');
                }
    
               }
            });
      
        })
      </script>
  <script type="text/javascript">
    $('#slug').focusout(function(e){
            e.preventDefault();
    
            var slug = $('#slug').val();
      
            $.ajax({
               type:'POST',
               url:"{{ route('metaslugverify.post') }}",
               data:{_token: "{{ csrf_token() }}",slug:slug},
               dataType:'json',
               success:function(data){
                if(data.exist){
                    $('#exist').html('<div class="alert alert-danger"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>Metas for slug <strong>'+slug+'</strong> already added. To update/edit this meta of this page, go to "Manage Metas" menu option.</div>');
                    $('#slug').val('');
                }else{
                    $('#exist').empty();
                }
    
               }
            });
      
        })
      </script>
<x-admin-footer />