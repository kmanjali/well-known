<x-admin-header />
<h1 class="h3 mb-3">Logo & Social Links</h1>
<div class="row">
    <div class="col-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body">

                    <form action="" method="POST" class="form-horizontal" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <div class="input-group mb-3">
                              <span class="input-group-text" id="basic-addon1"><i class="fa fa-facebook"></i></span>
                              <input class="form-control" type="text" name="facebook" @if(!empty($link->facebook)) value="{{$link->facebook}}" @endif placeholder="Enter facebook profile link">
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="input-group mb-3">
                              <span class="input-group-text" id="basic-addon1"><i class="fa fa-twitter"></i></span>
                              <input class="form-control" type="text" name="twitter" @if(!empty($link->twitter)) value="{{$link->twitter}}" @endif placeholder="Enter twitter profile link">
                            </div>
                        </div>
                        <div class="mb-3">
                          <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1"><i class="fa fa-pinterest-p"></i></span>
                            <input class="form-control" type="text" name="linkedin" @if(!empty($link->linkedin)) value="{{$link->linkedin}}" @endif placeholder="Enter Pinterest profile link">
                          </div>
                        </div>
                        <div class="mb-3">
                          <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1"><i class="fa fa-instagram"></i></span>
                            <input class="form-control" type="text" name="instagram" @if(!empty($link->instagram)) value="{{$link->instagram}}" @endif placeholder="Enter instagram profile link">
                          </div>
                        </div>
                        <div class="mb-3">
                            <div class="input-group mb-3">
                              <span class="input-group-text" id="basic-addon1"><i class="fa fa-youtube"></i></span>
                              <input class="form-control" type="text" name="youtube" @if(!empty($link->youtube)) value="{{$link->youtube}}" @endif placeholder="Enter youtube profile link">
                            </div>
                        </div>
                        <input type="hidden" name="old_logo" value="{{$link->logo}}">
                        <div class="mb-3">
                          <label>Logo upload</label>
                          <input id="file-upload" class="form-control" type="file" name="logo">
                      </div>
                        <div class="mb-3">
                                <button class="btn btn-info" type="submit">Submit Or Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-6">
          <div class="card">
              <div class="card-header">
                  <h5 class="card-title mb-0"></h5>
              </div>
              <div class="card-body">
                    <table class="table">
                        <tbody>
                            <tr>
                                <th><i class="fa fa-facebook" aria-hidden="true"></i></th>
                                <td>@if(!empty($link->facebook)) {{$link->facebook}} @else NA @endif</td>
                            </tr>
                            <tr>
                                <th><i class="fa fa-twitter" aria-hidden="true"></i></th>
                                <td>@if(!empty($link->twitter)) {{$link->twitter}} @else NA @endif</td>
                            </tr>
                            <tr>
                                <th><i class="fa fa-linkedin" aria-hidden="true"></i></th>
                                <td>@if(!empty($link->linkedin)) {{$link->linkedin}} @else NA @endif</td>
                            </tr>
                            <tr>
                                <th><i class="fa fa-instagram" aria-hidden="true"></i></th>
                                <td>@if(!empty($link->instagram)) {{$link->instagram}} @else NA @endif</td>
                            </tr>
                            <tr>
                                <th><i class="fa fa-youtube" aria-hidden="true"></i></th>
                                <td>@if(!empty($link->youtube)) {{$link->youtube}} @else NA @endif</td>
                            </tr>
                            <tr>
                                <th>Logo</th>
                                <td>@if(!empty($link->logo)) <img src="{{asset('assets/dashboard/images/banner/'.$link->logo)}}" height="100px"> @else NA @endif</td>
                            </tr>
                        </tbody>
                    </table>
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
<x-admin-footer />
