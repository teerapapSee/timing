@extends('admin.admin_template')
@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="#">แก้ไขหน้าพุทธสถานไท่หมิง หน้าบ้าน</a></li>
    <li class="breadcrumb-item active" aria-current="page">รูปหน้าปก</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <h5 class="card-title">รูปหน้าปก</h5>
    <form id="formComponent" action="{{route('updateTempleCoverPage')}}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="row">
          <div class="form-group col-12">
            <div>
                @if(isset($temple_cover_img_address))
                  <img src="{{url('storage/app/'.$temple_cover_img_address)}}" width="100px"/>
                @else
                  <img src="{{asset('images/slide2.jpg')}}" width="100px"/>
                @endif
            </div>
            <label for="temple_cover_img_address" class="form-label">รูปภาพ หน้าปก</label>
            <div>
                <input type="file" class="form-control-file" name="temple_cover_img_address" id="temple_cover_img_address">
                <div id="temple_cover_img_address_valid" class="invalid-feedback d-block"></div>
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
      $("input[name='temple_cover_img_address']").val("");
    });

    $("#temple_cover_img_address").change((e)=>{
      if($("#temple_cover_img_address").val()){
        if(
            $("#temple_cover_img_address").prop('files')[0].type == "image/jpeg" ||
            $("#temple_cover_img_address").prop('files')[0].type == "image/png" 
        ){
          $("#temple_cover_img_address_valid").html("");
        }else{
          $("#temple_cover_img_address_valid").html("กรุณาเลือกไฟล์เฉพาะประเภท .jpg หรือ .png เท่านั้น");
        }
      }else{
        $("#temple_cover_img_address_valid").html("");
      }
    });

   

    $("#saveBtn").click(()=>{
      let valid_temple_cover_img_address = true;
      if($("#temple_cover_img_address").val()){
        if(
          $("#temple_cover_img_address").prop('files')[0].type == "image/jpeg" ||
          $("#temple_cover_img_address").prop('files')[0].type == "image/png" 
        ){
          $("#temple_cover_img_address_valid").html("");
        }else{
          valid_temple_cover_img_address = false;
          $("#temple_cover_img_address_valid").html("กรุณาเลือกไฟล์เฉพาะประเภท .jpg หรือ .png เท่านั้น");
        }
      }else{
        $("#temple_cover_img_address_valid").html("");
      }
     
      if(valid_temple_cover_img_address){
        $("#confrimFormModal").modal("show");
      }
    })
 
  });

@endsection