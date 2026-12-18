@extends('admin.admin_template')
@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="#">แก้ไขหน้าหลัก</a></li>
    <li class="breadcrumb-item active" aria-current="page">ส่วนข้อความที่ 3</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <h5 class="card-title">ส่วนข้อความที่ 3</h5>
    <form id="formComponent" action="{{route('updateHomePageParaghap3')}}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="row">
          <div class="form-group col-12">
            <label for="displayInfor" class="form-label">การแสดงข้อมูล</label>
           <div class="row" style="margin-left: 0;">
              <div class="form-check col-2">
                <input <?php if($display == 0) { echo 'checked'; }else{ '';} ?> type="radio" class="form-check-input" id="displayInfor0" name="displayInfor" value="0">
                <label class="form-check-label" for="displayInfor0">ไม่แสดง</label>
              </div>
              <div class="form-check col-2">
                <input <?php if($display == 1) { echo 'checked'; }else{ '';} ?>  type="radio" class="form-check-input" id="displayInfor1" name="displayInfor" value="1">
                <label class="form-check-label" for="displayInfor1">แสดง</label>
              </div>
            </div>
          </div>
          <div class="form-group col-12">
            <label for="home_paraghap_3_topic" class="form-label">หัวเรื่อง</label>
            <div>
                <input value="{{isset($home_paraghap_3_topic) ? $home_paraghap_3_topic : "กิจกรรม ของพุทธสถาน"}}" type="text" class="form-control" name="home_paraghap_3_topic" id="home_paraghap_3_topic" placeholder="ระบุหัวเรื่อง">
            </div>
          </div>
          <div class="form-group col-12">
            <label for="home_paraghap_3_card1_topic" class="form-label">การ์ดที่ 1 หัวข้อ</label>
            <div>
                <input value="{{isset($home_paraghap_3_card1_topic) ? $home_paraghap_3_card1_topic : "ไหว้พระ สวดมนต์"}}" type="text" class="form-control" name="home_paraghap_3_card1_topic" id="home_paraghap_3_card1_topic" placeholder="ระบุการ์ดที่ 1 หัวข้อ">
            </div>
          </div>
          <div class="form-group col-12">
            <div>
                @if(isset($home_paraghap_3_card1_img_address))
                  <img src="{{url('storage/app/'.$home_paraghap_3_card1_img_address)}}" width="100px"/>
                @else
                  <img src="{{asset('images/card1.jpg')}}" width="100px"/>
                @endif
            </div>
            <label for="home_paraghap_3_card1_img_address" class="form-label">รูปภาพ</label>
            <div>
              <input type="file" class="form-control-file" name="home_paraghap_3_card1_img_address" id="home_paraghap_3_card1_img_address">
              <div id="home_paraghap_3_card1_img_address_valid" class="invalid-feedback d-block"></div>
            </div>
          </div>
          <div class="form-group col-12">
            <label for="home_paraghap_3_card2_topic" class="form-label">การ์ดที่ 2 หัวข้อ</label>
            <div>
                <input value="{{isset($home_paraghap_3_card2_topic) ? $home_paraghap_3_card2_topic : "ศึกษาหลักธรรม"}}" type="text" class="form-control" name="home_paraghap_3_card2_topic" id="home_paraghap_3_card2_topic" placeholder="ระบุการ์ดที่ 2 หัวข้อ">
            </div>
          </div>
          <div class="form-group col-12">
            <div>
                @if(isset($home_paraghap_3_card2_img_address))
                  <img src="{{url('storage/app/'.$home_paraghap_3_card2_img_address)}}" width="100px"/>
                @else
                  <img src="{{asset('images/card2.jpg')}}" width="100px"/>
                @endif
            </div>
            <label for="home_paraghap_3_card2_img_address" class="form-label">รูปภาพ</label>
            <div>
              <input type="file" class="form-control-file" name="home_paraghap_3_card2_img_address" id="home_paraghap_3_card2_img_address">
              <div id="home_paraghap_3_card2_img_address_valid" class="invalid-feedback d-block"></div>
            </div>
          </div>
          <div class="form-group col-12">
            <label for="home_paraghap_3_card3_topic" class="form-label">การ์ดที่ 3 หัวข้อ</label>
            <div>
                <input value="{{isset($home_paraghap_3_card3_topic) ? $home_paraghap_3_card3_topic : "ท่องพระสูตรอริยเจ้า"}}" type="text" class="form-control" name="home_paraghap_3_card3_topic" id="home_paraghap_3_card3_topic" placeholder="ระบุการ์ดที่ 3 หัวข้อ">
            </div>
          </div>
          <div class="form-group col-12">
            <div>
                @if(isset($home_paraghap_3_card3_img_address))
                  <img src="{{url('storage/app/'.$home_paraghap_3_card3_img_address)}}" width="100px"/>
                @else
                  <img src="{{asset('images/card3.jpg')}}" width="100px"/>
                @endif
            </div>
            <label for="home_paraghap_3_card3_img_address" class="form-label">รูปภาพ</label>
            <div>
              <input type="file" class="form-control-file" name="home_paraghap_3_card3_img_address" id="home_paraghap_3_card3_img_address">
              <div id="home_paraghap_3_card3_img_address_valid" class="invalid-feedback d-block"></div>
            </div>
          </div>
          <div class="form-group col-12">
            <label for="home_paraghap_3_card4_topic" class="form-label">การ์ดที่ 4 หัวข้อ</label>
            <div>
                <input value="{{isset($home_paraghap_3_card4_topic) ? $home_paraghap_3_card4_topic : "ช่วยเหลือผู้ประสบภัยพิบัติ"}}" type="text" class="form-control" name="home_paraghap_3_card4_topic" id="home_paraghap_3_card4_topic" placeholder="ระบุการ์ดที่ 4 หัวข้อ">
            </div>
          </div>
          <div class="form-group col-12">
            <div>
                @if(isset($home_paraghap_3_card4_img_address))
                  <img src="{{url('storage/app/'.$home_paraghap_3_card4_img_address)}}" width="100px"/>
                @else
                  <img src="{{asset('images/card4.jpg')}}" width="100px"/>
                @endif
            </div>
            <label for="home_paraghap_3_card4_img_address" class="form-label">รูปภาพ</label>
            <div>
              <input type="file" class="form-control-file" name="home_paraghap_3_card4_img_address" id="home_paraghap_3_card4_img_address">
              <div id="home_paraghap_3_card4_img_address_valid" class="invalid-feedback d-block"></div>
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
        home_paraghap_3_topic: {
          required: true,
          normalizer: function( value ) {
            return $.trim( value );
          }
        },
        home_paraghap_3_card1_topic: {
          required: true,
          normalizer: function( value ) {
            return $.trim( value );
          }
        },
        home_paraghap_3_card2_topic: {
          required: true,
          normalizer: function( value ) {
            return $.trim( value );
          }
        },
        home_paraghap_3_card3_topic: {
          required: true,
          normalizer: function( value ) {
            return $.trim( value );
          }
        },
        home_paraghap_3_card4_topic: {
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
        home_paraghap_3_topic: {
          required: "กรุณาระบุหัวเรื่อง"
        },
        home_paraghap_3_card1_topic: {
          required: "กรุณาระบุการ์ดที่ 1 หัวข้อ"
        },
        home_paraghap_3_card2_topic: {
          required: "กรุณาระบุการ์ดที่ 2 หัวข้อ"
        },
        home_paraghap_3_card3_topic: {
          required: "กรุณาระบุการ์ดที่ 3 หัวข้อ"
        },
        home_paraghap_3_card4_topic: {
          required: "กรุณาระบุการ์ดที่ 4 หัวข้อ"
        }
      }
    });
  });

@endsection