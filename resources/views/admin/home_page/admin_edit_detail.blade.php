@extends('admin.admin_template')
@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="#">แก้ไขหน้าหลัก</a></li>
    <li class="breadcrumb-item active" aria-current="page">รายละเอียดของหน้าแรก</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <h5 class="card-title">รายละเอียดของหน้าแรก</h5>
    <form id="formComponent" action="{{route('updateDetailHomePage')}}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="row">
          <div class="form-group col-12">
            <label for="home_Email" class="form-label">ที่อยู่ Email</label>
            <div>
                <input value="{{isset($home_Email) ? $home_Email : "timingfotang@gmail.com"}}" type="text" class="form-control" name="home_Email" id="home_Email" placeholder="ระบุที่อยู่ Email">
            </div>
          </div>
          <div class="form-group col-12">
            <label for="home_Tel" class="form-label">เบอร์โทรศัพท์</label>
            <div>
                <input value="{{isset($home_Tel) ? $home_Tel : "099999999"}}" type="text" class="form-control" name="home_Tel" id="home_Tel" placeholder="ระบุเบอร์โทรศัพท์">
            </div>
          </div>
          <div class="form-group col-12">
            <label for="home_Foot_col3_topic" class="form-label">ส่วนท้ายเว็บไซต์คอลัมภ์ที่ 3 ส่วนหัวเรื่อง</label>
            <div>
                <input value="{{isset($home_Foot_col3_topic) ? $home_Foot_col3_topic : "พุทธสถานไท่หมิง"}}" type="text" class="form-control" name="home_Foot_col3_topic" id="home_Foot_col3_topic" placeholder="ระบุส่วนท้ายเว็บไซต์คอลัมภ์ที่ 3 ส่วนหัวเรื่อง">
            </div>
          </div>
          <div class="form-group col-12">
            <label for="home_Foot_col3_detail" class="form-label">ส่วนท้ายเว็บไซต์คอลัมภ์ที่ 3 ส่วนเนื้อหา</label>
            <div>
                <input value="{{isset($home_Foot_col3_detail) ? $home_Foot_col3_detail : "ร่วมเป็นส่วนหนึ่งของการสร้างพุทธสถานเพื่อ เป็นสถานที่กล่อมเกลาจิตใจผู้คนให้ดีงาม เผยแพร่หลักธรรมพระธรรมคำสอนของพระศาสดาทั้งห้า ฟื้นฟูขนบธรรมเนียมและวัฒนธรรมที่ดีงาม"}}" type="text" class="form-control" name="home_Foot_col3_detail" id="home_Foot_col3_detail" placeholder="ระบุส่วนท้ายเว็บไซต์คอลัมภ์ที่ 3 ส่วนเนื้อหา">
            </div>
          </div>
          <div class="form-group col-12">
            <label for="home_Foot_col4_address" class="form-label">ส่วนท้ายเว็บไซต์คอลัมภ์ที่ 4 ที่อยู่สถานธรรม</label>
            <div>
                <input value="{{isset($home_Foot_col4_address) ? $home_Foot_col4_address : ""}}" type="text" class="form-control" name="home_Foot_col4_address" id="home_Foot_col4_address" placeholder="ระบุส่วนท้ายเว็บไซต์คอลัมภ์ที่ 4 ที่อยู่สถานธรรม">
            </div>
          </div>
          <div class="form-group col-12 d-flex justify-content-center mt-5">
            <button type="submit" class="d-none" id="saveBtnHide"></button>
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
   
    $('#home_paraghap_2_detail_mask').summernote({
        placeholder: 'ระบุรายละเอียดโดยย่อ',
        tabsize: 2,
        height: 100
    });
    
    $("#saveBtn").click(()=>{
        $("input[name='home_paraghap_2_detail']").val($("#home_paraghap_2_detail_mask").summernote("code") ? $("#home_paraghap_2_detail_mask").summernote("code") : "");
        $("#saveBtnHide").click();
    });

   
    $("#formComponent").validate({
      ignore: "",
      rules: {
        home_Email: {
          required: true,
          email: true,
          normalizer: function( value ) {
            return $.trim( value );
          }
        },
        home_Tel: {
          required: true,
          normalizer: function( value ) {
            return $.trim( value );
          }
        },
        home_Foot_col3_topic: {
          required: true,
          normalizer: function( value ) {
            return $.trim( value );
          }
        },
        home_Foot_col3_detail: {
          required: true,
          normalizer: function( value ) {
            return $.trim( value );
          }
        },
        home_Foot_col4_address: {
          required: true,
          normalizer: function( value ) {
            return $.trim( value );
          }
        }
      },
      errorPlacement: function(label, element) {
          $(label).addClass('invalid-feedback');
          $(label).insertAfter(element);
          $(element).addClass('is-invalid');
      },
      highlight: function (element, errorClass) {
          $(element).addClass("is-invalid");
      },
      unhighlight: function (element, errorClass) {
          $(element).removeClass("is-invalid");
      },
      wrapper: 'p',
      submitHandler: function(form) {
        $("#confrimFormModal").modal("show");
      },
      messages :{
        home_Email: {
          required: "กรุณาระบุที่อยู่ Email",
          email: "กรุณาระบุที่อยู่ Email ให้ถูกต้อง",
        },
        home_Tel: {
          required: "กรุณาระบุเบอร์โทรศัพท์"
        },
        home_Foot_col3_topic: {
          required: "กรุณาระบุส่วนท้ายเว็บไซต์คอลัมภ์ที่ 3 ส่วนหัวเรื่อง"
        },
        home_Foot_col3_detail: {
          required: "กรุณาระบุส่วนท้ายเว็บไซต์คอลัมภ์ที่ 3 ส่วนเนื้อหา"
        },
        home_Foot_col4_address: {
          required: "กรุณาระบุส่วนท้ายเว็บไซต์คอลัมภ์ที่ 4 ที่อยู่สถานธรรม"
        }
      }
    });
  });
@endsection