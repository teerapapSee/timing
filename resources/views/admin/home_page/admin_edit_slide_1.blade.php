@extends('admin.admin_template')
@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="#">แก้ไขหน้าหลัก</a></li>
    <li class="breadcrumb-item active" aria-current="page">ภาพสไลด์ที่ 1</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <h5 class="card-title">ภาพสไลด์ที่ 1</h5>
    <form id="formComponent" action="{{route('updateHomePageSlide1')}}" method="post" enctype="multipart/form-data">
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
          <div class="col-12">
            <table class="table table-bordered">
              <thead>
                <tr class="text-center">
                  <th width="10%">ลำดับ</th>
                  <th width="80%">เลือกภาพ</th>
                  <th width="10%">Action</th>
                </tr>
              </thead>
              <tbody id="tbodyRow">
                @if(count($slideImg)!=0)
                  @foreach ($slideImg as $item)
                    <tr>
                      <td class="text-center numberRow">{{$loop->index+1}}</td>
                      <td >
                        @if($item->status_image_in_local)
                            <p>รูปจากระบบ (หากไม่เพิ่มรูปภาพใดเลย จะแสดงรูปนี้)</p>
                            <img src="{{$item->image_url_in_local}}" width="150px"/>
                            <input type="hidden" class="status_image_in_local" name="status_image_in_local[{{$loop->index}}]" value="{{$item->status_image_in_local}}"/>
                            <input type="hidden" name="image_url_in_local[{{$loop->index}}]" value="{{$item->image_url_in_local}}"/>
                            <input type="hidden" name="image_id_old[{{$loop->index}}]" value=""/>
                        @else 
                            <img src="{{url('storage/app/'.$item->detail)}}" width="150px"/>
                            <input type="hidden" class="status_image_in_local" name="status_image_in_local[{{$loop->index}}]" value="{{$item->status_image_in_local}}"/>
                            <input type="hidden" name="image_url_in_local[{{$loop->index}}]" value=""/>
                            <input type="hidden" name="image_id_old[{{$loop->index}}]" value="{{$item->id}}"/>
                        @endif
                      </td>
                      <td ><button type="button" class="btn btn-danger" onclick="deleteRow(this)">ลบ</button></td>
                    </tr>
                  @endforeach
                @else 
                  <tr>
                    <td class="text-center numberRow">1</td>
                    <td >
                      <p>รูปจากระบบ (หากไม่เพิ่มรูปภาพใดเลย จะแสดงรูปนี้)</p>
                      <img src="{{asset('images/slide1.jpg')}}" width="150px"/>
                      <input type="hidden" class="status_image_in_local" name="status_image_in_local[0]" value="1"/>
                      <input type="hidden" name="image_url_in_local[0]" value="{{asset('images/slide1.jpg')}}"/>
                      <input type="hidden" name="image_id_old[0]" value=""/>
                    </td>
                    <td ><button type="button" class="btn btn-danger" onclick="deleteRow(this)">ลบ</button></td>
                  </tr>
                   <tr>
                    <td class="text-center numberRow">2</td>
                    <td >
                      <p>รูปจากระบบ (หากไม่เพิ่มรูปภาพใดเลย จะแสดงรูปนี้)</p>
                      <img src="{{asset('images/slide2.jpg')}}" width="150px"/>
                      <input type="hidden" class="status_image_in_local" name="status_image_in_local[1]" value="1"/>
                      <input type="hidden" name="image_url_in_local[1]" value="{{asset('images/slide2.jpg')}}" />
                      <input type="hidden" name="image_id_old[1]" value=""/>
                    </td>
                    <td ><button type="button" class="btn btn-danger" onclick="deleteRow(this)">ลบ</button></td>
                  </tr>
                @endif
              </tbody>
            </table>
            <button type="button" class="btn btn-primary btn-sm btn-block" id="addRow">เพิ่มภาพสไลด์</button>
          </div>
          <div class="form-group col-12 d-flex justify-content-center mt-5">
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
      
    });

    
    $("#addRow").click(()=>{
      $("#tbodyRow").append(`
          <tr>
            <td class="text-center numberRow">`+($("#tbodyRow").children().length+1)+`</td>
            <td >
              <input type="file" class="form-control-file detailFile" name="detail[`+($("#tbodyRow").children().length)+`]" onchange="checkFileType(this)">
              <input type="hidden" class="status_image_in_local" name="status_image_in_local[`+($("#tbodyRow").children().length)+`]" value="0"/>
              <input type="hidden" name="image_url_in_local[`+($("#tbodyRow").children().length)+`]" value=""/>
              <input type="hidden" name="image_id_old[`+($("#tbodyRow").children().length)+`]" value=""/>
              <div class="invalid-feedback d-block detailSlideValid"></div>
            </td>
            <td ><button type="button" class="btn btn-danger" onclick="deleteRow(this)">ลบ</button></td>
          </tr>
      `);

    });
    
    $("#saveBtn").click(()=>{
      let tr = $("#tbodyRow").children();
      let checkValid = true;
      let checkValidTwoFile = 0;
      let status_image_in_local = $(".status_image_in_local");
      if(status_image_in_local.length){
        for(let i = 0;i<status_image_in_local.length;i++){
          if($(status_image_in_local.get(i)).val()==1){
            checkValidTwoFile += 1;
          }
        }
      }
      if($(".detailFile").length){
        for(let i = 0;i<tr.length;i++){
          if($($(tr).get(i)).find(".detailFile").length){
            if($($($(tr).get(i)).find(".detailFile")[0]).val()){
              if(
                $($($(tr).get(i)).find(".detailFile")[0]).prop('files')[0].type == "image/jpeg" ||
                $($($(tr).get(i)).find(".detailFile")[0]).prop('files')[0].type == "image/png" 
              ){
                $($($($($(tr).get(i)).find(".detailFile")[0]).parent()).find(".detailSlideValid")).html("");
                checkValidTwoFile += 1;
              }else{
                $($($($($(tr).get(i)).find(".detailFile")[0]).parent()).find(".detailSlideValid")).html("กรุณาเลือกไฟล์เฉพาะประเภท .jpg หรือ .png เท่านั้น");
                checkValid = false;
              }
            }else{
              $($($($($(tr).get(i)).find(".detailFile")[0]).parent()).find(".detailSlideValid")).html("");
            }
          }
        }
      }
      if(tr.length>=2){
        if(checkValid){
          if(checkValidTwoFile>=2){
            $("#confrimFormModal").modal("show");
          }else{
            $("#alertModalLabel").html("กรุณาเพิ่มข้อมูลรายการอย่างน้อย 2 รายการ");
            $("#alertModal").modal("show");
          }
        }
      }else{
        $("#alertModalLabel").html("กรุณาเพิ่มข้อมูลรายการอย่างน้อย 2 รายการ");
        $("#alertModal").modal("show");
      }
    });
  });

  function deleteRow(e){
    $($(e).parent().parent()).remove();
    let numberRow = $(".numberRow");
    for(let i = 0;i<numberRow.length;i++){
      $(numberRow.get(i)).html(i+1);
      let input = $($(numberRow.get(i)).parent()).find("input");
      for(let j = 0;j<input.length;j++){
        $(input.get(j)).attr("name",$(input.get(j)).attr("name").substring(0,$(input.get(j)).attr("name").indexOf("["))+"["+i+"]");
      }
    }
  }

  function checkFileType(e){
      if($(e).val()){
        if(
          $(e).prop('files')[0].type == "image/jpeg" ||
          $(e).prop('files')[0].type == "image/png" 
        ){
          $($($(e).parent()).find(".detailSlideValid")).html("");
        }else{
          $($($(e).parent()).find(".detailSlideValid")).html("กรุณาเลือกไฟล์เฉพาะประเภท .jpg หรือ .png เท่านั้น");
        }
      }else{
        $($($(e).parent()).find(".detailSlideValid")).html("");
      }
  }

@endsection