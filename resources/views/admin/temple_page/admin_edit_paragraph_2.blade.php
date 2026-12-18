@extends('admin.admin_template')
@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="#">แก้ไขหน้าพุทธสถานไท่หมิง หน้าบ้าน</a></li>
    <li class="breadcrumb-item active" aria-current="page">ส่วนรูปภาพ Time line</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Time Line</h5>
    <form id="formComponent" action="{{route('updateTempleParaghap2Page')}}" method="post" enctype="multipart/form-data">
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
            <div class="form-group">
              <label for="temple_paraghap2_main_topic" class="form-label">หัวข้อหลัก</label>
              <input type="text" value="{{$temple_timeline_topic}}" class="form-control temple_paraghap2_main_topic" name="temple_paraghap2_main_topic" placeholder="ระบุหัวข้อหลัก">
              <div class="invalid-feedback d-block temple_paraghap2_main_topic_valid"></div>
            </div>
            <table class="table table-bordered">
              <thead>
                <tr class="text-center">
                  <th width="10%">ลำดับ</th>
                  <th width="30%">รายละเอียด</th>
                  <th width="50%">เลือกรูปภาพ</th>
                  <th width="10%">Action</th>
                </tr>
              </thead>
              <tbody id="tbodyRow">
               @if(count($timeline)!=0)
                  @for($i=0;$i<count($timeline);$i++)
                    <tr>
                      <td class="text-center numberRow">{{$i+1}}</td>
                      <td >
                        <input type="hidden" class="timeline_id" value="{{$timeline[$i]->id}}" name="id[{{$i}}]"/>
                        <label for="temple_paraghap1_topic" class="form-label">หัวข้อ</label>
                        <input type="text" value="{{$timeline[$i]->topic}}" class="form-control temple_paraghap2_topic" name="temple_paraghap2_topic[{{$i}}]">
                        <div class="invalid-feedback d-block temple_paraghap2_topic_valid"></div>
                        <br/>
                        <label for="temple_paraghap2_dateText" class="form-label">รายละเอียดหรือวันที่</label>
                        <input type="text" value="{{$timeline[$i]->dateText}}" class="form-control temple_paraghap2_dateText" name="temple_paraghap2_dateText[{{$i}}]">
                        <div class="invalid-feedback d-block temple_paraghap2_dateText_valid"></div>
                      </td>
                      <td >
                        <button type="button" class="btn btn-primary btn-sm" style="width:100%;display:inline-block;" onclick="addRowImg(this,{{$i}})">เพิ่ม รูปภาพ</button>
                        <div class="rowOldImg" style="width:100%" >
                            <br/>
                          @for($j=0;$j<count($timeline[$i]->timeline_img);$j++)
                            <div >
                              <input class="itemImg timelineImgOld" type="hidden" name="timelineImgOld[{{$i}}][{{$j}}]" value="{{$timeline[$i]->timeline_img[$j]->detail}}"/>
                              <img style="display:inline-block;" src="{{url('storage/app/'.$timeline[$i]->timeline_img[$j]->detail)}}" width="150px">
                              <button style="display:inline-block;" type="button" class="btn btn-danger" onclick="deleteOldImg(this,{{$i}})">ลบรูป</button>
                            </div>
                            <br/><br/>
                          @endfor
                        </div>
                        <div class="rowImg" style="width:100%" ></div>
                        <div class="invalid-feedback d-block rowImg_valid"></div>

                      </td>
                      <td ><button type="button" class="btn btn-danger" onclick="deleteRow(this)">ลบ</button></td>
                    </tr>
                  @endfor
               @endif
              </tbody>
            </table>
            <button type="button" class="btn btn-primary btn-sm btn-block" id="addRow">เพิ่ม Time Line</button>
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

     $("#addRow").click(()=>{
      $("#tbodyRow").append(`
          <tr>
            <td class="text-center numberRow">`+($("#tbodyRow").children().length+1)+`</td>
            <td >
              <input type="hidden" class="timeline_id" value="" name="id[`+($("#tbodyRow").children().length)+`]"/>
              <label for="temple_paraghap1_topic" class="form-label">หัวข้อ</label>
              <input placeholder="ระบุหัวข้อ" type="text" class="form-control temple_paraghap2_topic" name="temple_paraghap2_topic[`+($("#tbodyRow").children().length)+`]">
              <div class="invalid-feedback d-block temple_paraghap2_topic_valid"></div>
              <br/>
              <label for="temple_paraghap2_dateText" class="form-label">รายละเอียดหรือวันที่</label>
              <input placeholder="ระบุรายละเอียดหรือวันที่" type="text" class="form-control temple_paraghap2_dateText" name="temple_paraghap2_dateText[`+($("#tbodyRow").children().length)+`]">
              <div class="invalid-feedback d-block temple_paraghap2_dateText_valid"></div>
            </td>
            <td >
              <button type="button" class="btn btn-primary btn-sm" style="width:100%;display:inline-block;" onclick="addRowImg(this,`+($("#tbodyRow").children().length)+`)">เพิ่ม รูปภาพ</button>
              <div class="rowImg" style="width:100%" ></div>
              <div class="invalid-feedback d-block rowImg_valid"></div>

            </td>
            <td ><button type="button" class="btn btn-danger" onclick="deleteRow(this)">ลบ</button></td>
          </tr>
      `);

    });

   
    $("#saveBtn").click(()=>{
      let tr = $("#tbodyRow").children();
      let checkValid = true;
      if($(".temple_paraghap2_topic").length){

        
          if(!$($(".temple_paraghap2_main_topic").get(0)).val().trim()){
            checkValid = false;
            $($(".temple_paraghap2_main_topic_valid").get(0)).html("กรุณาระบุหัวข้อหลัก");
          }else{
            $($(".temple_paraghap2_main_topic_valid").get(0)).html("");
          }
         for(let i = 0;i<tr.length;i++){
            if($($(tr).get(i)).find(".temple_paraghap2_topic").length){
              if(!$($($(tr).get(i)).find(".temple_paraghap2_topic")[0]).val().trim()){
                checkValid = false;
                $($($(tr).get(i)).find(".temple_paraghap2_topic_valid")[0]).html("กรุณาระบุหัวข้อ");
              }else{
                $($($(tr).get(i)).find(".temple_paraghap2_topic_valid")[0]).html("");
              }

              if(!$($($(tr).get(i)).find(".temple_paraghap2_dateText")[0]).val().trim()){
                checkValid = false;
                $($($(tr).get(i)).find(".temple_paraghap2_dateText_valid")[0]).html("กรุณาระบุรายละเอียดหรือวันที่");
              }else{
                $($($(tr).get(i)).find(".temple_paraghap2_dateText_valid")[0]).html("");
              }

              
              if($($($(tr).get(i)).find(".timelineImg")).length){
                let statusCkFileRequire = true;
                let statusCkFileType = true;
                for(let j = 0;j<$($($(tr).get(i)).find(".timelineImg")).length;j++){
                  if(!$($($($(tr).get(i)).find(".timelineImg")).get(j)).val()){
                    checkValid = false;
                    statusCkFileRequire = false;
                  }
                  if($($($($(tr).get(i)).find(".timelineImg")).get(j)).val()){
                    if(
                      !($($($($(tr).get(i)).find(".timelineImg")).get(j)).prop('files')[0].type == "image/jpeg" ||
                      $($($($(tr).get(i)).find(".timelineImg")).get(j)).prop('files')[0].type == "image/png") 
                    ){
                      checkValid = false;
                      statusCkFileType = false;
                    }
                  }
                }
                if(statusCkFileRequire){
                  if(statusCkFileType){
                    $($($(tr).get(i)).find(".rowImg_valid")[0]).html("");
                  }else{
                    $($($(tr).get(i)).find(".rowImg_valid")[0]).html("กรุณาเลือกไฟล์เฉพาะประเภท .jpg หรือ .png เท่านั้น");
                  }
                }else{
                  $($($(tr).get(i)).find(".rowImg_valid")[0]).html("กรุณาเลือกรูปภาพให้ครบ");
                }
              }else{
                if($($($(tr).get(i)).find(".timelineImgOld")).length==0){
                  checkValid = false;
                  $($($(tr).get(i)).find(".rowImg_valid")[0]).html("กรุณาระบุรูปภาพ อย่างน้อย 1 รูป");
                }else{
                   $($($(tr).get(i)).find(".rowImg_valid")[0]).html("");
                }
              }
            }
         }
      }

      if(tr.length){
        if(checkValid){
          $("#confrimFormModal").modal("show");
        }
      }else{
        $("#alertModalLabel").html("กรุณาเพิ่มข้อมูลรายการอย่างน้อย 1 รายการ");
        $("#alertModal").modal("show");
      }

    });

  });

  function addRowImg(element,numArray){
    $($($(element).parent().parent()).find('.rowImg')).append(`
      <div>
        <br/>
        <input style="display:inline-block;width:49%" type="file" class="form-control-file timelineImg itemImg"  name="timelineImg[`+numArray+`][`+$($($($(element).parent().parent()).find('.rowImg')).find('.itemImg')).length+`]">
        <button style="display:inline-block;" type="button" class="btn btn-danger" onclick="deleteImg(this,`+numArray+`)">ลบรูป</button>
        <br/>
      </div>
      
    `);
  }
  
  function deleteRowImg(element){
    $($($(element).parent().parent()).find('.rowImg')).html("");
  }

  function deleteImg(element,numList){

    let parent = $($(element).parent().parent());
    $($(element).parent()).remove() 
    for(let i = 0;i<$($(parent).find(".itemImg")).length;i++){
      $($($(parent).find(".itemImg")).get(i)).attr("name","timelineImg["+numList+"]["+i+"]")
    }
  }

  function deleteOldImg(element,numList){
    let parent = $($(element).parent().parent());
    $($(element).parent()).remove() 
    for(let i = 0;i<$($(parent).find(".itemImg")).length;i++){
      $($($(parent).find(".itemImg")).get(i)).attr("name","timelineImgOld["+numList+"]["+i+"]")
    }

  }

  function deleteRow(element){
    $($(element).parent().parent()).remove();
    for(let i = 0;i<$("#tbodyRow > tr").length;i++){
      $($($($("#tbodyRow > tr").get(i)).find(".numberRow"))[0]).html(i+1);
      $($($($("#tbodyRow > tr").get(i)).find(".timeline_id"))[0]).attr("name","id["+i+"]")
      $($($($("#tbodyRow > tr").get(i)).find(".temple_paraghap2_topic"))[0]).attr("name","temple_paraghap2_topic["+i+"]")
      $($($($("#tbodyRow > tr").get(i)).find(".temple_paraghap2_dateText"))[0]).attr("name","temple_paraghap2_dateText["+i+"]")
      for(let j = 0;j<$($($("#tbodyRow > tr").get(i)).find(".timelineImg")).length;j++){
        $($($($("#tbodyRow > tr").get(i)).find(".timelineImg")).get(j)).attr("name","timelineImg["+i+"]["+j+"]")
      }
      for(let j = 0;j<$($($("#tbodyRow > tr").get(i)).find(".timelineImgOld")).length;j++){
        $($($($("#tbodyRow > tr").get(i)).find(".timelineImgOld")).get(j)).attr("name","timelineImgOld["+i+"]["+j+"]")
      }
    }
  }
@endsection