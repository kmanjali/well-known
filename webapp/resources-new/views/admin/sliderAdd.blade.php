<x-admin-header />

<h1 class="h3 mb-3">Add Banner</h1>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body">

                @if(session()->has('success'))
                    <div class="alert alert-success"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>{{session('success')}}</div>
                @elseif(session()->has('failed'))
                    <div class="alert alert-danger"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>{{session('failed')}}</div>
                @endif

                <form action="" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-sm-2 imgUp">
                        <div class="imagePreview"></div>
                    <label class="btn btn-info">
                        Upload<input type="file" name="site_image[]" class="uploadFile img" value="Upload Photo" style="width: 0px;height: 0px;overflow: hidden;">
                                    </label>
                        </div><!-- col-2 -->
                        <i class="fa fa-plus imgAdd"></i>
                    </div><!-- row -->
                    <button type="submit" class="btn btn-primary btn-lg">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>

<h1 class="h3 mb-3">Manage Banner</h1>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Banner</th>
                            <th>Added on</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $count = 1;
                        @endphp
                        @foreach($banners as $banner)
                        <tr>
                            <td>{{$count}}</td>
                            <td><img src="{{asset('assets/dashboard/images/banner/'.$banner->banner)}}" style="height: 60px;"></td>
                            <td>{{date('d M Y', strtotime($banner->created_at))}}</td>
                            <td>
                                <button type="button" onClick="add_data()" class="btn btn-primary">Edit</button>
                                <button type="button" onclick="return deletebanner({{$banner->id}}, '{{$banner->banner}}')" class="btn btn-danger btn-sm">Delete</button>
                            </td>
                        </tr>
                        @php
                            $count++;
                        @endphp
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@include('scripts.script_image_upload')

<script type="text/javascript">

  </script>
<x-admin-footer />
