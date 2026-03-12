<x-admin-header />

<h1 class="h3 mb-3">Update Timeline</h1>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body">

                <form action="" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Title <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <input class="form-control" type="text" name="title" value="{{$timeline->title}}" placeholder="Enter for you story" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Image <span class="text-danger"></span></label>
                        <div class="col-sm-10">
                            <input class="form-control" type="file" name="image">
                        </div>
                    </div>
                    <input type="hidden" value="{{$timeline->image}}" name="old_image">
                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Start Date <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <input class="form-control" type="date" value="{{$timeline->start_date}}" name="start_date" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">End Date <span class="text-danger">*</span></label>
                        <div class="col-sm-10">
                            <input class="form-control" type="date" value="{{$timeline->end_date}}" name="end_date" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Description</label>
                        <div class="col-sm-10">
                            <textarea id="short_description" name="description">{{$timeline->description}}</textarea>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="row">
                            <div class="col-sm-2">
                            </div>
                            <div class="col-sm-10">
                                <button class="btn btn-primary" type="submit">Update Timeline</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@if(session()->has('success'))
<script>
    $(document).ready(function(){
        createAlert('','Success!','{{session("success")}}','success',true,false,'alert_messages');
    })
</script>
@endif
@if(session()->has('failed'))
<script>
    $(document).ready(function(){
        createAlert('Opps!','Something went wrong','{{session("failed")}}','danger',true,false,'alert_messages');
    })
</script>
@endif

@include('scripts.script_text_editor')
<x-admin-footer />