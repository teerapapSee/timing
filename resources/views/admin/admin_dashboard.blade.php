@extends('admin.admin_template')
@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item active" aria-current="page">หน้าหลักระบบหลังบ้าน</li>
  </ol>
</nav>
<div class="card" style="width: 100%">
    <div class="card-body">
        <p class="card-text">ระบบเว็บไซต์หลังบ้านของเว็บไซต์พุทธสถานไท่หมิง เพื่อแก้ไข เปลี่ยนแปลงข้อมูล เว็บไซต์พุทธสถานไท่หมิง สามารถดำเนินการได้ที่ระบบนี้</p>
        <div class="alert alert-danger" role="alert">
            โปรดดำเนินการแก้ไขข้อมูลด้วยความระมัดระวังเพราะเนื้อหา จะมีผลโดยตรงต่อ ระบบเว็บไซต์หน้าบ้านพุทธสถานไท่หมิง
        </div>
    </div>
    <img src="{{asset('images/admin_home.jpg')}}" class="card-img-top" alt="...">
</div>
@endsection

@section('script')
@endsection