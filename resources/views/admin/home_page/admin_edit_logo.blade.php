@extends('admin.admin_template')
@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="#">แก้ไขหน้าหลัก</a></li>
    <li class="breadcrumb-item active" aria-current="page">โลโก้</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <h5 class="card-title">โลโก้</h5>
    <form id="formComponent" action="{{route('updateLogoHomePage')}}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="row">
          <div class="form-group col-12">
            <div>
                @if(isset($home_logo_main_img_address))
                  <img src="{{url('storage/app/'.$home_logo_main_img_address)}}" width="100px"/>
                @else
                  <img src="{{asset('images/logo.png')}}" width="100px"/>
                @endif
            </div>
            <label for="home_logo_main_img_address" class="form-label">รูปภาพ โลโก้หลัก</label>
            <div>
                <input type="file" class="form-control-file" name="home_logo_main_img_address" id="home_logo_main_img_address">
                <div id="home_logo_main_img_address_valid" class="invalid-feedback d-block"></div>
            </div>
          </div>
          <div class="form-group col-12">
            <div>
                @if(isset($system_logo_ico_img_address))
                  <img src="{{url('storage/app/'.$system_logo_ico_img_address)}}" width="100px"/>
                @else
                  <img src="{{asset('images/logo.ico')}}" width="100px"/>
                @endif
            </div>
            <label for="system_logo_ico_img_address" class="form-label">รูปภาพ โลโก้แสดงส่วนหัวของเบราว์เซอร์ เฉพาะนามสกุล .ico เท่านั้น</label>
            <div>
              <input type="file" class="form-control-file" name="system_logo_ico_img_address" id="system_logo_ico_img_address">
              <div id="system_logo_ico_img_address_valid" class="invalid-feedback d-block"></div>
            </div>
          </div>
          <div class="form-group col-12 d-flex justify-content-center">
            <button type="button" class="btn btn-success mr-3" id="saveBtn">บันทึก</button>
            <button type="button" class="btn btn-secondary" id="clearForm">ล้างค่า</button>
          </div>
        </div>
    </form>
  </div>
</div>

@endsection
@section('script')
  $( document ).ready(function() {
    @if (session('statusSave'))
      @if (session('statusSave')=="success")
        $("#saveSuccessModal").modal("show");
      @endif
      @if (session('statusSave')=="fail")
        $("#saveFailModal").modal("show");
      @endif
    @endif
    $("#clearForm").click(()=>{
      $("input[name='home_logo_main_img_address']").val("");
      $("input[name='system_logo_ico_img_address']").val("");
    });

    $("#home_logo_main_img_address").change((e)=>{
      if($("#home_logo_main_img_address").val()){
        if(
            $("#home_logo_main_img_address").prop('files')[0].type == "image/jpeg" ||
            $("#home_logo_main_img_address").prop('files')[0].type == "image/png" 
        ){
          $("#home_logo_main_img_address_valid").html("");
        }else{
          $("#home_logo_main_img_address_valid").html("กรุณาเลือกไฟล์เฉพาะประเภท .jpg หรือ .png เท่านั้น");
        }
      }else{
        $("#home_logo_main_img_address_valid").html("");
      }
    });

    $("#system_logo_ico_img_address").change((e)=>{
      if($("#system_logo_ico_img_address").val()){
        if(
            $("#system_logo_ico_img_address").prop('files')[0].type == "image/x-icon"
        ){
          $("#system_logo_ico_img_address_valid").html("");
        }else{
          $("#system_logo_ico_img_address_valid").html("กรุณาเลือกไฟล์เฉพาะประเภท .ico เท่านั้น");
        }
      }else{
        $("#system_logo_ico_img_address_valid").html("");
      }
    });

    $("#saveBtn").click(()=>{
      let valid_home_logo_main_img_address = true;
      let valid_system_logo_ico_img_address = true;
      if($("#home_logo_main_img_address").val()){
        if(
          $("#home_logo_main_img_address").prop('files')[0].type == "image/jpeg" ||
          $("#home_logo_main_img_address").prop('files')[0].type == "image/png" 
        ){
          $("#home_logo_main_img_address_valid").html("");
        }else{
          valid_home_logo_main_img_address = false;
          $("#home_logo_main_img_address_valid").html("กรุณาเลือกไฟล์เฉพาะประเภท .jpg หรือ .png เท่านั้น");
        }
      }else{
        $("#home_logo_main_img_address_valid").html("");
      }
      if($("#system_logo_ico_img_address").val()){
        if(
          $("#system_logo_ico_img_address").prop('files')[0].type == "image/x-icon"
        ){
          $("#system_logo_ico_img_address_valid").html("");
        }else{
          valid_system_logo_ico_img_address = false;
          $("#system_logo_ico_img_address_valid").html("กรุณาเลือกไฟล์เฉพาะประเภท .ico เท่านั้น");
        }
      }else{
        $("#system_logo_ico_img_address_valid").html("");
      }
      if(valid_home_logo_main_img_address && valid_system_logo_ico_img_address){
        $("#confrimFormModal").modal("show");
      }
    })
 
  });
@endsection