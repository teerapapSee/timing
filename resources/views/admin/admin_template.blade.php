<!DOCTYPE html>
<html>
<head>
<title>Timing Admin</title>
    <link rel="icon" type="image/x-icon" href="{{isset($iconBrowser) ? ($iconBrowser->detail!="" ? url('storage/app/'.$iconBrowser->detail) : asset('images/logo.ico')) : asset('images/logo.ico')}}">
    <link rel="stylesheet" href="{{asset('library/bootstrap-4.6.0/dist/css/bootstrap.min.css')}}" />
    <link rel="stylesheet" href="{{asset('library/fontawesome-free-5.15.3-web/css/all.css')}}" />
    <link rel="stylesheet" href="{{asset('css/golbal.css')}}" />
    <link rel="stylesheet" href="{{asset('css/admin/menu_sidebar.css')}}" />
    <link href="{{asset('library/summernote-0.8.18/summernote-bs4.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('library/DataTables-master/media/css/jquery.dataTables.min.css')}}" />

    <script src="{{asset('library/jquery-3.6.0.js')}}"></script>
    <script src="{{asset('library/popper-1.16.0.min.js')}}"></script>
    <script src="{{asset('library/bootstrap-4.6.0/dist/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('library/fontawesome-free-5.15.3-web/js/all.js')}}"></script>
    <script src="{{asset('library/jquery-validation-1.19.3/dist/jquery.validate.js')}}"></script>
    <script src="{{asset('library/summernote-0.8.18/summernote-bs4.min.js')}}"></script>
    <script src="{{asset('library/DataTables-master/media/js/jquery.dataTables.min.js')}}"></script>
    
    <style>
        @font-face {
            font-family: "Kanit-Light";
            src:url("{{asset('fonts/Kanit_Light.ttf')}}");
        }

        *:not(i){
            font-family: "Kanit-Light" !important;
        }
    </style>
</head>
<body>
<div class="page-wrapper chiller-theme toggled">
  <a id="show-sidebar" class="btn btn-sm btn-dark" href="#">
    <i class="fas fa-bars"></i>
  </a>
    <nav id="sidebar" class="sidebar-wrapper">
    <div class="sidebar-content">
      <div class="sidebar-brand">
        <a href="#">ระบบหลังบ้าน พุทธสถานไท่หมิง</a>
        <div id="close-sidebar">
          <i class="fas fa-times"></i>
        </div>
      </div>
      <div class="sidebar-header">
        <div class="user-pic">
          <img class="img-responsive img-rounded" src="{{asset('images/admin_profile.jpg')}}"
            alt="User picture">
        </div>
        <div class="user-info">
          <p class="user-role">ผู้ดูแลระบบ</p>
          <p class="user-role">พุทธสถานไท่หมิง</p>
          <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button type="submit" class="btn btn-danger btn-sm" >ออกจากระบบ</button>
          </form>
        </div>
      </div>
      <div class="sidebar-menu">
        <ul>
         
          <li id="admin_dashboard">
            <a href="{{route('admin_dashboard')}}">
              <i class="fa fas fa-columns"></i>
              <span>หน้าหลักระบบหลังบ้าน</span>
            </a>
          </li>
          <li class="header-menu">
            <span>แก้ไขเว็บไซต์หน้าบ้าน</span>
          </li>
          <li class="sidebar-dropdown">
            <a href="#">
              <i class="fa fas fa-align-justify"></i>
              <span>แก้ไขหน้าหลัก</span>
            </a>
            <div class="sidebar-submenu">
              <ul>
                <li id="pageEditLogoHomePage">
                  <a href="{{route('pageEditLogoHomePage')}}">โลโก้
                  </a>
                </li>
                <li id="pageEditDetailHomePage">
                  <a href="{{route('pageEditDetailHomePage')}}">รายละเอียดของหน้าแรก
                  </a>
                </li>
                <li id="pageEditHomePageSlide1">
                  <a href="{{route('pageEditHomePageSlide1')}}">ภาพสไลด์ที่ 1
                  </a>
                </li>
                <li id="pageEditHomePageParaghap2">
                  <a href="{{route('pageEditHomePageParaghap2')}}">ส่วนข้อความที่ 2
                  </a>
                </li>
                 <li id="pageEditHomePageParaghap3">
                  <a href="{{route('pageEditHomePageParaghap3')}}">ส่วนรูปแบบ กาดข้อความที่ 3
                  </a>
                </li>
              </ul>
            </div>
          </li>
          <li class="sidebar-dropdown">
            <a href="#">
              <i class="fa fas fa-align-justify"></i>
              <span>แก้ไขหน้าพุทธสถานไท่หมิง</span>
            </a>
            <div class="sidebar-submenu">
              <ul>
                <li id="pageEditTempleCoverPage">
                  <a href="{{route('pageEditTempleCoverPage')}}">รูปภาพปกของหน้าเว็บ
                  </a>
                </li>
                <li id="pageEditTempleParaghap1Page">
                  <a href="{{route('pageEditTempleParaghap1Page')}}">ส่วนข้อความที่ 1
                  </a>
                </li>
                <li id="pageEditTempleParaghap2Page">
                  <a href="{{route('pageEditTempleParaghap2Page')}}">ส่วนรูปภาพ Time line
                  </a>
                </li>
                <li id="pageEditTempleParaghap3Page">
                  <a href="{{route('pageEditTempleParaghap3Page')}}">ส่วนตารางแสดงรูปการก่อสร้าง
                  </a>
                </li>
              </ul>
            </div>
          </li>
        </ul>
      </div>
      <!-- sidebar-menu  -->
    </div>
  </nav>
    <main class="page-content">
        <div class="container-fluid">
            @yield('content')
        </div>
    </main>
</div>
<div class="modal fade" id="confrimFormModal" tabindex="-1" role="dialog" aria-labelledby="confrimFormModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-12 text-center">
            <h5 class="modal-title" id="confrimFormModalLabel">ยืนยันการบันทึก ?</h5>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" onclick="formComponent.submit();">ตกลง</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">ยกเลิก</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="confrimDeleteFormModal" tabindex="-1" role="dialog" aria-labelledby="confrimFormModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-12 text-center">
            <h5 class="modal-title" id="confrimFormModalLabel">ยืนยันการลบ ?</h5>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <form action="" id="modalDeleteForm" method="post">
          @csrf
          <input name="id" value="" class="d-none" id="modalDeleteForm_id"/>
          <button type="submit" class="btn btn-success">ตกลง</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">ยกเลิก</button>
        </form>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="confrimFormModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-12 text-center">
            <h5 class="modal-title" id="alertModalLabel"></h5>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" data-dismiss="modal">ตกลง</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="saveSuccessModal" tabindex="-1" role="dialog" aria-labelledby="confrimFormModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-12 text-center">
            <h5 class="modal-title" id="confrimFormModalLabel">บันทึกสำเร็จ</h5>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" data-dismiss="modal">ตกลง</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="saveFailModal" tabindex="-1" role="dialog" aria-labelledby="confrimFormModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-12 text-center">
            <h5 class="modal-title text-danger" id="confrimFormModalLabel">บันทึกไม่สำเร็จ</h5>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" data-dismiss="modal">ตกลง</button>
      </div>
    </div>
  </div>
</div>
<script>
$( document ).ready(function() {
    if (window.getSelection().rangeCount >= 1) {var r = window.getSelection().getRangeAt(0);}
    $(".sidebar-dropdown > a").click(function() {
        $(".sidebar-submenu").slideUp(200);
        if (
            $(this)
            .parent()
            .hasClass("active")
        ) {
            $(".sidebar-dropdown").removeClass("active");
            $(this)
            .parent()
            .removeClass("active");
        } else {
            $(".sidebar-dropdown").removeClass("active");
            $(this)
            .next(".sidebar-submenu")
            .slideDown(200);
            $(this)
            .parent()
            .addClass("active");
        }
    });

    $("#close-sidebar").click(function() {
    $(".page-wrapper").removeClass("toggled");
    });
    $("#show-sidebar").click(function() {
    $(".page-wrapper").addClass("toggled");
    });
    
    if('{{$routeType}}' === 'main'){
       $("#{{$route}}").addClass("active");
    }else{
       $("#{{$route}}").parent().parent().parent().find( "a:nth-child(1)" ).click();
       $("#{{$route}}").addClass("active");
    }
   
    
});
@yield('script')
</script>

</body>
</html>