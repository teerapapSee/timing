<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<title>Timing Admin</title>
    <link rel="icon" type="image/x-icon" href="{{isset($iconBrowser) ? ($iconBrowser->detail!="" ? url('storage/app/'.$iconBrowser->detail) : asset('images/logo.ico')) : asset('images/logo.ico')}}">
    <link rel="stylesheet" href="{{asset('library/bootstrap-4.6.0/dist/css/bootstrap.min.css')}}" />
    <link rel="stylesheet" href="{{asset('css/golbal.css')}}" />
    <link rel="stylesheet" href="{{asset('css/admin/login.css')}}" />

    <script src="{{asset('library/jquery-3.6.0.js')}}"></script>
    <script src="{{asset('library/bootstrap-4.6.0/dist/js/bootstrap.min.js')}}"></script>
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
<div class="wrapper fadeInDown">
  <div id="formContent">
    <!-- Tabs Titles -->

    <!-- Icon -->
    <div class="fadeIn first text-center">
        <img width="80px" src="{{isset($iconMain) ? ($iconMain->detail!="" ? url('storage/app/'.$iconMain->detail) : asset('images/logo.png')) : asset('images/logo.png')}}" alt="image"> 
        <p>ผู้ดูแลระบบ พุทธสถานไท่หมิง</p>
    </div>

    <!-- Login Form -->
    <form action="{{route('admin_login_stroe')}}" method="post">
         @csrf
      <input type="text" id="login" class="fadeIn second" name="email" placeholder="อีเมลล์">
      <input type="password" id="password" class="fadeIn third" name="password" placeholder="รหัสผ่าน">
      <input type="submit" class="fadeIn fourth" value="เข้าสู่ระบบ">
    </form>
   

    
    @if ($errors->any())
    <div class="alert alert-danger text-left" role="alert">
        @foreach ($errors->all() as $error)
            <p>{{$error == "The email field is required." ? "* โปรดระบุอีเมลล์" : ""}}</p>
            <p>{{$error == "The password field is required." ? "* โปรดระบุรหัสผ่าน" : ""}}</p>
            <p>{{$error == "These credentials do not match our records." ? "* ไม่พบข้อมูลผู้ใช้งาน" : ""}}</p>
            <p>{{$error == "The email must be a valid email address." ? "* โปรดระบุอีเมลล์ให้ถูกต้อง" : ""}}</p>
        @endforeach
    </div> 
    @endif
  </div>
</div>


</body>
</html>