@extends('admin.admin_template')
@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="#">แก้ไขหน้าหลัก</a></li>
    <li class="breadcrumb-item active" aria-current="page">ส่วนข้อความที่ 2</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <h5 class="card-title">ส่วนข้อความที่ 2</h5>
    <form id="formComponent" action="{{route('updateHomePageParaghap2')}}" method="post" enctype="multipart/form-data">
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
            <label for="home_paraghap_2_topic" class="form-label">หัวเรื่อง</label>
            <div>
                <input value="{{isset($home_paraghap_2_topic) ? $home_paraghap_2_topic : "สถานธรรม คืออะไร ?"}}" type="text" class="form-control" name="home_paraghap_2_topic" id="home_paraghap_2_topic" placeholder="ระบุหัวเรื่อง">
            </div>
          </div>
          <div class="form-group col-12">
            <label for="home_paraghap_2_detail" class="form-label">รายละเอียดโดยย่อ</label>
            <div>
              <div id="home_paraghap_2_detail_mask">
                <?php echo isset($home_paraghap_2_detail) ? html_entity_decode($home_paraghap_2_detail) : "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum" ?>
              </div>
              <input type="hidden" name="home_paraghap_2_detail" id="home_paraghap_2_detail"/>
            </div>
          </div>
          <div class="form-group col-12">
            <div>
                @if(isset($home_paraghap_2_img_address))
                  <img src="{{url('storage/app/'.$home_paraghap_2_img_address)}}" width="100px"/>
                @else
                  <img src="{{asset('images/fotung.png')}}" width="100px"/>
                @endif
            </div>
            <label for="home_paraghap_2_img_address" class="form-label">รูปภาพ</label>
            <div>
              <input type="file" class="form-control-file" name="home_paraghap_2_img_address" id="home_paraghap_2_img_address">
              <div id="home_paraghap_2_img_address_valid" class="invalid-feedback d-block"></div>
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

    $.validator.addMethod("noteRequired", function(value, element) {
      if($('#home_paraghap_2_detail_mask').summernote('isEmpty')) {
        return false;
      }else {
        let text = $("#home_paraghap_2_detail_mask").summernote("code").replace(/&nbsp;|<\/?[^>]+(>|$)/g, "").trim();
        if (text.length == 0) {
            return false;
        } else {
            return true;
        }
      }
    });
    $("#formComponent").validate({
      ignore: "",
      rules: {
        home_paraghap_2_topic: {
          required: true,
          normalizer: function( value ) {
            return $.trim( value );
          }
        },
        home_paraghap_2_detail: {
          noteRequired:true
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
        home_paraghap_2_topic: {
          required: "กรุณาระบุหัวเรื่อง"
        },
        home_paraghap_2_detail: {
          noteRequired: "กรุณาระบุรายละเอียดโดยย่อ"
        }
      }
    });
  });

@endsection