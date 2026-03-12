{{----------------- Offcavas start  ---------------}}

<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
    <div class="offcanvas-header border-bottom">
      <h3 id="offcanvasRightLabel" class="mt-2 mb-0">Configuration</h3>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <!-- Dark Mode Toggle - Enhanced -->
      <div class="d-flex align-items-center justify-content-between mb-4 p-3 bg-light rounded">
        <div>
          <i class="fa fa-moon-o me-2"></i>
          <span class="fw-bold">Dark Mode</span>
        </div>
        <div class="form-check form-switch mb-0">
          <input class="form-check-input" type="checkbox" id="dark_mode_swtich" onchange="return darkmodeswitch('dark_mode')" @if(!empty(request()->cookie('sidebar')) && request()->cookie('sidebar') == 'dark_mode') checked @endif>
        </div>
      </div>

      <!-- Sidebar Color Section -->
      <div class="mb-4">
        <h5 class="sidebar_title mb-3 d-flex align-items-center">
          <i class="fa fa-paint-brush me-2"></i>
          <span>Sidebar Color</span>
        </h5>

        <!-- Single Colors -->
        <div class="mb-3">
          <h6 class="text-muted mb-2">Solid Colors</h6>
          <div class="d-flex flex-wrap gap-2">
            <div class="color-option">
              <input type="radio" id="color-0" name="sidebar_color" onchange="return setting('default')" @if(!empty(request()->cookie('sidebar')) && request()->cookie('sidebar') == 'default') checked @endif>
              <label for="color-0" class="bg-primary" data-bs-toggle="tooltip" title="Default Color">
                <span class="check-icon"><i class="fa fa-check"></i></span>
              </label>
            </div>

            <div class="color-option">
              <input type="radio" id="color-1" name="sidebar_color" onchange="return setting('sidebar_green')" @if(!empty(request()->cookie('sidebar')) && request()->cookie('sidebar') == 'sidebar_green') checked @endif>
              <label for="color-1" class="bg-success" data-bs-toggle="tooltip" title="Green">
                <span class="check-icon"><i class="fa fa-check"></i></span>
              </label>
            </div>

            <div class="color-option">
              <input type="radio" id="color-2" name="sidebar_color" onchange="return setting('sidebar_blue')" value="sidebar_blue" @if(!empty(request()->cookie('sidebar')) && request()->cookie('sidebar') == 'sidebar_blue') checked @endif>
              <label for="color-2" class="bg-info" data-bs-toggle="tooltip" title="Light Blue">
                <span class="check-icon"><i class="fa fa-check"></i></span>
              </label>
            </div>

            <div class="color-option">
              <input type="radio" id="color-3" name="sidebar_color" onchange="return setting('sidebar_pink')" @if(!empty(request()->cookie('sidebar')) && request()->cookie('sidebar') == 'sidebar_pink') checked @endif>
              <label for="color-3" class="bg-pink" data-bs-toggle="tooltip" title="Pink">
                <span class="check-icon"><i class="fa fa-check"></i></span>
              </label>
            </div>

            <div class="color-option">
              <input type="radio" id="color-4" name="sidebar_color" onchange="return setting('sidebar_red')" @if(!empty(request()->cookie('sidebar')) && request()->cookie('sidebar') == 'sidebar_red') checked @endif>
              <label for="color-4" class="bg-danger" data-bs-toggle="tooltip" title="Red">
                <span class="check-icon"><i class="fa fa-check"></i></span>
              </label>
            </div>
          </div>
        </div>

        <!-- Gradient Colors -->
        <div class="mb-3">
          <h6 class="text-muted mb-2">Gradient Colors</h6>
          <div class="d-flex flex-wrap gap-2">
            <div class="color-option">
              <input type="radio" id="sidebar_grade1" name="sidebar_color" onchange="return setting('sidebar_grade1')" @if(!empty(request()->cookie('sidebar')) && request()->cookie('sidebar') == 'sidebar_grade1') checked @endif>
              <label for="sidebar_grade1" class="bg-gradient-1" data-bs-toggle="tooltip" title="Purple Gradient">
                <span class="check-icon"><i class="fa fa-check"></i></span>
              </label>
            </div>

            <div class="color-option">
              <input type="radio" id="sidebar_grade2" name="sidebar_color" onchange="return setting('sidebar_grade2')" @if(!empty(request()->cookie('sidebar')) && request()->cookie('sidebar') == 'sidebar_grade2') checked @endif>
              <label for="sidebar_grade2" class="bg-gradient-2" data-bs-toggle="tooltip" title="Blue Gradient">
                <span class="check-icon"><i class="fa fa-check"></i></span>
              </label>
            </div>

            <div class="color-option">
              <input type="radio" id="sidebar_grade3" name="sidebar_color" onchange="return setting('sidebar_grade3')" @if(!empty(request()->cookie('sidebar')) && request()->cookie('sidebar') == 'sidebar_grade3') checked @endif>
              <label for="sidebar_grade3" class="bg-gradient-3" data-bs-toggle="tooltip" title="Teal Gradient">
                <span class="check-icon"><i class="fa fa-check"></i></span>
              </label>
            </div>

            <div class="color-option">
              <input type="radio" id="sidebar_grade4" name="sidebar_color" onchange="return setting('sidebar_grade4')" @if(!empty(request()->cookie('sidebar')) && request()->cookie('sidebar') == 'sidebar_grade4') checked @endif>
              <label for="sidebar_grade4" class="bg-gradient-4" data-bs-toggle="tooltip" title="Green Gradient">
                <span class="check-icon"><i class="fa fa-check"></i></span>
              </label>
            </div>

            <div class="color-option">
              <input type="radio" id="sidebar_grade5" name="sidebar_color" onchange="return setting('sidebar_grade5')" @if(!empty(request()->cookie('sidebar')) && request()->cookie('sidebar') == 'sidebar_grade5') checked @endif>
              <label for="sidebar_grade5" class="bg-gradient-5" data-bs-toggle="tooltip" title="Orange Gradient">
                <span class="check-icon"><i class="fa fa-check"></i></span>
              </label>
            </div>

            <div class="color-option">
              <input type="radio" id="sidebar_grade6" name="sidebar_color" onchange="return setting('sidebar_grade6')" @if(!empty(request()->cookie('sidebar')) && request()->cookie('sidebar') == 'sidebar_grade6') checked @endif>
              <label for="sidebar_grade6" class="bg-gradient-6" data-bs-toggle="tooltip" title="Red Gradient">
                <span class="check-icon"><i class="fa fa-check"></i></span>
              </label>
            </div>

            <div class="color-option">
              <input type="radio" id="sidebar_grade7" name="sidebar_color" onchange="return setting('sidebar_grade7')" @if(!empty(request()->cookie('sidebar')) && request()->cookie('sidebar') == 'sidebar_grade7') checked @endif>
              <label for="sidebar_grade7" class="bg-gradient-7" data-bs-toggle="tooltip" title="Pink Gradient">
                <span class="check-icon"><i class="fa fa-check"></i></span>
              </label>
            </div>

            <div class="color-option">
              <input type="radio" id="sidebar_grade8" name="sidebar_color" onchange="return setting('sidebar_grade8')" @if(!empty(request()->cookie('sidebar')) && request()->cookie('sidebar') == 'sidebar_grade8') checked @endif>
              <label for="sidebar_grade8" class="bg-gradient-8" data-bs-toggle="tooltip" title="Deep Purple Gradient">
                <span class="check-icon"><i class="fa fa-check"></i></span>
              </label>
            </div>
          </div>
        </div>
      </div>
    </div>
</div>

<style>
  /* Custom CSS for the improved design */
  .color-option {
    position: relative;
    width: 36px;
    height: 36px;
  }

  .color-option input[type="radio"] {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
  }

  .color-option label {
    display: block;
    width: 100%;
    height: 100%;
    border-radius: 4px;
    cursor: pointer;
    border: 2px solid transparent;
    transition: all 0.2s;
    position: relative;
    overflow: hidden;
  }

  .color-option input[type="radio"]:checked + label {
    border-color: #495057;
    transform: scale(1.1);
  }

  .color-option .check-icon {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: white;
    opacity: 0;
    font-size: 14px;
  }

  .color-option input[type="radio"]:checked + label .check-icon {
    opacity: 1;
  }

  /* Custom background classes for gradient options */
  .bg-pink {
    background-color: #e83e8c;
  }

  .bg-gradient-1 {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  }

  .bg-gradient-2 {
    background: linear-gradient(135deg, #6B73FF 0%, #000DFF 100%);
  }

  .bg-gradient-3 {
    background: linear-gradient(135deg, #2AF598 0%, #009EFD 100%);
  }

  .bg-gradient-4 {
    background: linear-gradient(135deg, #3BB78F 0%, #0BAB64 100%);
  }

  .bg-gradient-5 {
    background: linear-gradient(135deg, #FDEB71 0%, #F8D800 100%);
  }

  .bg-gradient-6 {
    background: linear-gradient(135deg, #FF5858 0%, #F857A6 100%);
  }

  .bg-gradient-7 {
    background: linear-gradient(135deg, #FF9A9E 0%, #FAD0C4 100%);
  }

  .bg-gradient-8 {
    background: linear-gradient(135deg, #A18CD1 0%, #FBC2EB 100%);
  }

  /* Dark mode toggle styling */
  .offcanvas-body .form-switch .form-check-input {
    width: 3em;
    height: 1.5em;
  }

  .offcanvas-body .form-switch .form-check-input:checked {
    background-color: #0d6efd;
    border-color: #0d6efd;
  }
</style>

<script>
  // Initialize tooltips
  document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });
  });
</script>

{{----------------- Offcavas end  ---------------}}

<script>
    function setting(color){

        $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('configuration.post') }}",
           data:{_token: "{{ csrf_token() }}",color:color},
           dataType:'json',
           success:function(data){

            $("#overlay").fadeOut(300);
            if(data.success){
              var url = '{{asset("assets/dashboard/css/themes")}}/'+color+'.css';
              $("#color").html('<link href="'+url+'" rel="stylesheet">');
                //$("#color").load(location.href + " #color");
            }

           }
        });
    }
</script>
<script>
  function darkmodeswitch(color){
    if($('#dark_mode_swtich').is(":checked")){
      status = 0;
    }else{
      status = 1;
    }

    $("#overlay").fadeIn(300);
        $.ajax({
           type:'POST',
           url:"{{ route('configuration.post') }}",
           data:{_token: "{{ csrf_token() }}",color:color,status:status},
           dataType:'json',
           success:function(data){

              $("#overlay").fadeOut(300);

              if(data.success){
                var url = '{{asset("assets/dashboard/css/themes")}}/'+color+'.css';
                if(status == 1){
                  $("#color").empty();
                }else{
                  $("#color").html('<link href="'+url+'" rel="stylesheet">');
                }
            }
           }
        });
}
</script>

</div>
</main>
<div id="alert_messages"></div>
<footer class="footer">
    <div class="container-fluid">
        <div class="row text-muted">
            <div class="col-6 text-start">
                <p class="mb-0">
                    &copy; {{date('Y')}} | All rights reserved
                </p>
            </div>
            <div class="col-6 text-end">

            </div>
        </div>
    </div>
</footer>
</div>
</div>

<script src="{{asset('assets/dashboard')}}/js/app.js"></script>
<script src="{{asset('assets/dashboard')}}/js/select2.full.min.js"></script>
<script src="{{asset('assets/dashboard')}}/js/form-plugins.js" type="text/javascript"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
var ctx = document.getElementById("chartjs-dashboard-line").getContext("2d");
var gradient = ctx.createLinearGradient(0, 0, 0, 225);
gradient.addColorStop(0, "rgba(215, 227, 244, 1)");
gradient.addColorStop(1, "rgba(215, 227, 244, 0)");
// Line chart
new Chart(document.getElementById("chartjs-dashboard-line"), {
    type: "line",
    data: {
        labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
        datasets: [{
            label: "Sales ($)",
            fill: true,
            backgroundColor: gradient,
            borderColor: window.theme.primary,
            data: [
                2115,
                1562,
                1584,
                1892,
                1587,
                1923,
                2566,
                2448,
                2805,
                3438,
                2917,
                3327
            ]
        }]
    },
    options: {
        maintainAspectRatio: false,
        legend: {
            display: false
        },
        tooltips: {
            intersect: false
        },
        hover: {
            intersect: true
        },
        plugins: {
            filler: {
                propagate: false
            }
        },
        scales: {
            xAxes: [{
                reverse: true,
                gridLines: {
                    color: "rgba(0,0,0,0.0)"
                }
            }],
            yAxes: [{
                ticks: {
                    stepSize: 1000
                },
                display: true,
                borderDash: [3, 3],
                gridLines: {
                    color: "rgba(0,0,0,0.0)"
                }
            }]
        }
    }
});
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {
// Pie chart
new Chart(document.getElementById("chartjs-dashboard-pie"), {
    type: "pie",
    data: {
        labels: ["Chrome", "Firefox", "IE"],
        datasets: [{
            data: [4306, 3801, 1689],
            backgroundColor: [
                window.theme.primary,
                window.theme.warning,
                window.theme.danger
            ],
            borderWidth: 5
        }]
    },
    options: {
        responsive: !window.MSInputMethodContext,
        maintainAspectRatio: false,
        legend: {
            display: false
        },
        cutoutPercentage: 75
    }
});
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {
// Bar chart
new Chart(document.getElementById("chartjs-dashboard-bar"), {
    type: "bar",
    data: {
        labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
        datasets: [{
            label: "This year",
            backgroundColor: window.theme.primary,
            borderColor: window.theme.primary,
            hoverBackgroundColor: window.theme.primary,
            hoverBorderColor: window.theme.primary,
            data: [54, 67, 41, 55, 62, 45, 55, 73, 60, 76, 48, 79],
            barPercentage: .75,
            categoryPercentage: .5
        }]
    },
    options: {
        maintainAspectRatio: false,
        legend: {
            display: false
        },
        scales: {
            yAxes: [{
                gridLines: {
                    display: false
                },
                stacked: false,
                ticks: {
                    stepSize: 20
                }
            }],
            xAxes: [{
                stacked: false,
                gridLines: {
                    color: "transparent"
                }
            }]
        }
    }
});
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {
var markers = [{
        coords: [31.230391, 121.473701],
        name: "Shanghai"
    },
    {
        coords: [28.704060, 77.102493],
        name: "Delhi"
    },
    {
        coords: [6.524379, 3.379206],
        name: "Lagos"
    },
    {
        coords: [35.689487, 139.691711],
        name: "Tokyo"
    },
    {
        coords: [23.129110, 113.264381],
        name: "Guangzhou"
    },
    {
        coords: [40.7127837, -74.0059413],
        name: "New York"
    },
    {
        coords: [34.052235, -118.243683],
        name: "Los Angeles"
    },
    {
        coords: [41.878113, -87.629799],
        name: "Chicago"
    },
    {
        coords: [51.507351, -0.127758],
        name: "London"
    },
    {
        coords: [40.416775, -3.703790],
        name: "Madrid "
    }
];
var map = new jsVectorMap({
    map: "world",
    selector: "#world_map",
    zoomButtons: true,
    markers: markers,
    markerStyle: {
        initial: {
            r: 9,
            strokeWidth: 7,
            stokeOpacity: .4,
            fill: window.theme.primary
        },
        hover: {
            fill: window.theme.primary,
            stroke: window.theme.primary
        }
    },
    zoomOnScroll: false
});
window.addEventListener("resize", () => {
    map.updateSize();
});
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {
var date = new Date(Date.now() - 5 * 24 * 60 * 60 * 1000);
var defaultDate = date.getUTCFullYear() + "-" + (date.getUTCMonth() + 1) + "-" + date.getUTCDate();
document.getElementById("datetimepicker-dashboard").flatpickr({
    inline: true,
    prevArrow: "<span title=\"Previous month\">&laquo;</span>",
    nextArrow: "<span title=\"Next month\">&raquo;</span>",
    defaultDate: defaultDate
});
});
</script>

{{----------- Bootstrap Alerts  ----------------}}
<script>
    function createAlert(title, summary, details, severity, dismissible, autoDismiss, appendToId) {
  var iconMap = {
    info: "fa fa-info-circle",
    success: "fa fa-thumbs-up",
    warning: "fa fa-exclamation-triangle",
    danger: "fa ffa fa-exclamation-circle"
  };

  var iconAdded = false;

  var alertClasses = ["alert", "animated", "flipInX"];
  alertClasses.push("alert-" + severity.toLowerCase());

  if (dismissible) {
    alertClasses.push("data-bs-dismiss");
  }

  var msgIcon = $("<i />", {
    "class": iconMap[severity] // you need to quote "class" since it's a reserved keyword
  });

  var msg = $("<div />", {
    "class": alertClasses.join(" ") // you need to quote "class" since it's a reserved keyword
  });

  if (title) {
    var msgTitle = $("<h4 />", {
      html: title
    }).appendTo(msg);

    if(!iconAdded){
      msgTitle.prepend(msgIcon);
      iconAdded = true;
    }
  }

  if (summary) {
    var msgSummary = $("<strong />", {
      html: summary
    }).appendTo(msg);

    if(!iconAdded){
      msgSummary.prepend(msgIcon);
      iconAdded = true;
    }
  }

  if (details) {
    var msgDetails = $("<p />", {
      html: details
    }).appendTo(msg);

    if(!iconAdded){
      msgDetails.prepend(msgIcon);
      iconAdded = true;
    }
  }


  if (dismissible) {
    var msgClose = $("<span />", {
      "class": "close", // you need to quote "class" since it's a reserved keyword
      "data-bs-dismiss": "alert",
      html: "<i class='fa fa-times-circle'></i>"
    }).appendTo(msg);
  }

  $('#' + appendToId).prepend(msg);

  if(autoDismiss){
    setTimeout(function(){
      msg.addClass("flipOutX");
      setTimeout(function(){
        msg.remove();
      },1000);
    }, 5000);
  }
}
</script>
<script>
  $('.modal').on('shown.bs.modal', function (e) {
      $(this).find('.select2_demo_1').select2({
          dropdownParent: $(this).find('.modal-content')
      });
  })
  </script>

<script>
  /*setInterval(function(){
    $("#notification-rf1").load(location.href + " #notification-rf1");
    $("#notification-rf2").load(location.href + " #notification-rf2");
}, 5000);*/
</script>

</body>

</html>
