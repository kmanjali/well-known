<x-admin-header />
<h1 class="h3 mb-3">Contact Detail</h1>
<div class="row">
    <div class="col-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"></h5>
            </div>
            <div class="card-body">
                <form id="contacts" class="form-horizontal">
                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Contact Email</label>
                        <div class="col-sm-10">
                            <input class="form-control" id="email" type="text" @if(!empty($contact->email)) value="{{$contact->email}}" @endif placeholder="Email address">
                            <span class="small"><strong>Hint:</strong> multiple Emails saperated by comma(,).</span>

                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Contact Number</label>
                        <div class="col-sm-10">
                            <input class="form-control" id="contact_number" type="text" @if(!empty($contact->phone)) value="{{$contact->phone}}" @endif placeholder="Enter contact numbers">
                            <span class="small"><strong>Hint:</strong> Enter multiple numbers saperated by comma(,).</span>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Contact Address</label>
                        <div class="col-sm-10">
                            <div class="row">
                            <div class="col-sm-4">
                                <input class="form-control" id="state" type="text" @if(!empty($contact->state)) value="{{$contact->state}}" @endif placeholder="Enter State">
                            </div>
                            <div class="col-sm-4">
                                <input class="form-control" id="city" type="text" @if(!empty($contact->city)) value="{{$contact->city}}" @endif placeholder="Enter City">
                            </div>
                            <div class="col-sm-4">
                                <input class="form-control" id="street_address" type="text" @if(!empty($contact->street_address)) value="{{$contact->street_address}}" @endif placeholder="Enter street address">
                            </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-2 col-form-label">Contact Map Link</label>
                        <div class="col-sm-10">
                            <input class="form-control" id="map" type="text" @if(!empty($contact->map)) value="{{$contact->map}}" @endif  placeholder="Map link from google map">
                            <span class="small">Enter URL from iframe.</span>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-sm-10 ml-sm-auto">
                            <button class="btn btn-info" type="submit">Submit Or Update</button>
                        </div>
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
            <div class="card-body page-content">
                <table class="table">
                    <tbody>
                            @php
                                $email = explode(',', $contact->email);
                                $count = count($email);
                            @endphp
                            @for($i=0; $i<$count; $i++)
                                <tr>
                                    <th><i class="fa fa-envelope" aria-hidden="true"></i></th>
                                    <td>{{$email[$i]}}</td>
                                </tr>
                            @endfor
                            @php
                                $phone = explode(',', $contact->phone);
                                $count = count($phone);
                            @endphp
                            @for($i=0; $i<$count; $i++)
                                <tr>
                                    <th><i class="fa fa-volume-control-phone" aria-hidden="true"></i></th>
                                    <td>{{$phone[$i]}}</td>
                                </tr>
                            @endfor
                            <tr>
                                <th><i class="fa fa-map-marker" aria-hidden="true"></i></th>
                                <td>{{$contact->street_address}}, {{$contact->city}}, {{$contact->state}} </td>
                            </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $('#contacts').submit(function(e){
        e.preventDefault();
        var email = $('#email').val();
        var phone = $('#contact_number').val();
        var state = $('#state').val();
        var city = $('#city').val();
        var street_address = $('#street_address').val();
        var map = $('#map').val();

            $("#overlay").fadeIn(300);
            $.ajax({
               type:'POST',
               url:"{{ route('contactdetail.post') }}",
               data:{_token: "{{ csrf_token() }}",email:email,phone:phone,state:state,city:city,street_address:street_address,map:map},
               dataType:'json',
               success:function(data){

                $("#overlay").fadeOut(300);
                if(data.success){
                    createAlert('','Success!','Contact info has been updated successfully.','success',true,false,'alert_messages');
                    $(".page-content").load(location.href + " .page-content");
                }

               }
            });

        })
      </script>
<x-admin-footer />
