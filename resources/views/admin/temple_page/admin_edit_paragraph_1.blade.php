@extends('admin.admin_template')
@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="#">แก้ไขหน้าพุทธสถานไท่หมิง หน้าบ้าน</a></li>
    <li class="breadcrumb-item active" aria-current="page">ส่วนข้อความที่ 1</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <h5 class="card-title">ส่วนข้อความที่ 1</h5>
    <form id="formComponent" action="{{route('updateTempleParaghap1Page')}}" method="post" enctype="multipart/form-data">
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
                  <th width="50%">เนื้อหา</th>
                  <th width="30%">รูปภาพ</th>
                  <th width="10%"></th>
                </tr>
              </thead>
              <tbody id="tbodyRow">
                @if(count($paragraph)==0)
                <tr>
                  <td class="text-center numberRow">1</td>
                  <td>
                    <input type="hidden" class="temple_id" value="" name="id[0]"/>
                    <div>
                      <div class="form-group col-12">
                        <label for="temple_paraghap1_topic" class="form-label">หัวเรื่อง</label>
                        <div>
                            <input value="หัวข้อ 1" type="text" class="form-control temple_paraghap1_topic" name="temple_paraghap1_topic[0]" placeholder="ระบุหัวเรื่อง">
                            <div class="invalid-feedback d-block temple_paraghap1_topic_valid"></div>
                        </div>
                      </div>
                      <div class="form-group col-12">
                        <label for="temple_paraghap1_detail" class="form-label">ข้อความ</label>
                        <div class="temple_paraghap1_detail_mask">
                          Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum
                        </div>
                        <input type="hidden" name="temple_paraghap1_detail[0]" class="temple_paraghap1_detail"/>
                        <div class="invalid-feedback d-block temple_paraghap1_detail_valid"></div>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div>
                      <img src="{{asset('images/slide1.jpg')}}" width="100px"/>
                    </div>
                    <br><br>
                    <div>
                      <input type="file" class="form-control-file temple_paraghap1_img_address basic" name="temple_paraghap1_img_address[0]">
                      <div class="invalid-feedback d-block temple_paraghap1_img_address_valid"></div>
                    </div>
                  </td>
                  <td>
                    <button type="button" class="btn btn-danger" onclick="deleteRow(this)">ลบ</button>
                  </td>
                </tr>
                @else
                  @for($i=0;$i<count($paragraph);$i++)
                <tr>
                  <td class="text-center numberRow">{{$i+1}}</td>
                  <td>
                    <input type="hidden" class="temple_id" value="{{$paragraph[$i]->id}}" name="id[{{$i}}]"/>
                    <div>
                      <div class="form-group col-12">
                        <label for="temple_paraghap1_topic" class="form-label">หัวเรื่อง</label>
                        <div>
                            <input value="{{$paragraph[$i]->topic}}" type="text" class="form-control temple_paraghap1_topic" name="temple_paraghap1_topic[{{$i}}]" placeholder="ระบุหัวเรื่อง">
                            <div class="invalid-feedback d-block temple_paraghap1_topic_valid"></div>
                        </div>
                      </div>
                      <div class="form-group col-12">
                        <label for="temple_paraghap1_detail" class="form-label">ข้อความ</label>
                        <div class="temple_paraghap1_detail_mask">
                          <?php echo html_entity_decode($paragraph[$i]->text_detail); ?>
                        </div>
                        <input type="hidden" name="temple_paraghap1_detail[{{$i}}]" class="temple_paraghap1_detail"/>
                        <div class="invalid-feedback d-block temple_paraghap1_detail_valid"></div>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div>
                        @if(!$paragraph[$i]->status_image_in_local)
                          <img src="{{url('storage/app/'.$paragraph[$i]->image_detail)}}" width="100px"/>
                        @else
                          <img src="{{$paragraph[$i]->image_url_in_local}}" width="100px"/>
                        @endif
                    </div>
                    <br><br>
                    <div>
                      <input type="file" class="form-control-file temple_paraghap1_img_address basic" name="temple_paraghap1_img_address[{{$i}}]">
                      <div class="invalid-feedback d-block temple_paraghap1_img_address_valid"></div>
                    </div>
                  </td>
                  <td>
                    <button type="button" class="btn btn-danger" onclick="deleteRow(this)">ลบ</button>
                  </td>
                </tr>
                  @endfor 
                @endif
              </tbody>
            </table>
            <button type="button" class="btn btn-primary btn-sm btn-block" id="addRow">เพิ่มเนื้อหา</button>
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

    $('.temple_paraghap1_detail_mask').summernote({
        placeholder: 'ระบุช้อความ',
        tabsize: 2,
        height: 100
    });
    
    $("#addRow").click(()=>{
      $("#tbodyRow").append(`
          <tr>
            <td class="text-center numberRow">`+($("#tbodyRow").children().length+1)+`</td>
            <td>
              <input type="hidden" class="temple_id" value="" name="id[`+($("#tbodyRow").children().length)+`]"/>
              <div>
                <div class="form-group col-12">
                  <label for="temple_paraghap1_topic" class="form-label">หัวเรื่อง</label>
                  <div>
                      <input value="" type="text" class="form-control temple_paraghap1_topic" name="temple_paraghap1_topic[`+($("#tbodyRow").children().length)+`]" placeholder="ระบุหัวเรื่อง">
                      <div class="invalid-feedback d-block temple_paraghap1_topic_valid"></div>
                  </div>
                </div>
                <div class="form-group col-12">
                  <label for="temple_paraghap1_detail" class="form-label">ข้อความ</label>
                  <div class="temple_paraghap1_detail_mask">
                  </div>
                  <input type="hidden" name="temple_paraghap1_detail[`+($("#tbodyRow").children().length)+`]" class="temple_paraghap1_detail"/>
                  <div class="invalid-feedback d-block temple_paraghap1_detail_valid"></div>
                </div>
              </div>
            </td>
            <td>
              <div>
                <input type="file" class="form-control-file temple_paraghap1_img_address" name="temple_paraghap1_img_address[`+($("#tbodyRow").children().length)+`]">
                <div class="invalid-feedback d-block temple_paraghap1_img_address_valid"></div>
              </div>
            </td>
            <td ><button type="button" class="btn btn-danger" onclick="deleteRow(this)">ลบ</button></td>
          </tr>
      `);
      $('.temple_paraghap1_detail_mask').summernote({
        placeholder: 'ระบุช้อความ',
        tabsize: 2,
        height: 100
      });
    });
    
    $("#saveBtn").click(()=>{
      let tr = $("#tbodyRow").children();
      let checkValid = true;
      if($(".temple_paraghap1_detail").length){
        for(let i = 0;i<tr.length;i++){

          if($($(tr).get(i)).find(".temple_paraghap1_detail").length){
            if(!$($($(tr).get(i)).find(".temple_paraghap1_topic")[0]).val().trim()){
              checkValid = false;
              $($($(tr).get(i)).find(".temple_paraghap1_topic_valid")[0]).html("กรุณาระบุหัวเรื่อง");
            }else{
              $($($(tr).get(i)).find(".temple_paraghap1_topic_valid")[0]).html("");
            }




            if(!$($($(tr).get(i)).find(".temple_paraghap1_detail_mask")[0]).summernote("code").trim()){
              checkValid = false;
              $($($(tr).get(i)).find(".temple_paraghap1_detail_valid")[0]).html("กรุณาระบุช้อความ");
            }else{
              $($($(tr).get(i)).find(".temple_paraghap1_detail_valid")[0]).html("");
            }
            let statusCkFile = false;
            if($($($(tr).get(i)).find(".temple_paraghap1_img_address.basic")).length){
              if($($($(tr).get(i)).find(".temple_paraghap1_img_address")[0]).val()){
                statusCkFile = true;
              }
            }else{
              if($($($(tr).get(i)).find(".temple_paraghap1_img_address")[0]).val()){
                statusCkFile = true;
              }else{
                checkValid = false;
                $($($(tr).get(i)).find(".temple_paraghap1_img_address_valid")[0]).html("กรุณาเลือกรูปภาพ");
              }
            }
            if(statusCkFile){
              if(
                $($($(tr).get(i)).find(".temple_paraghap1_img_address")[0]).prop('files')[0].type == "image/jpeg" ||
                $($($(tr).get(i)).find(".temple_paraghap1_img_address")[0]).prop('files')[0].type == "image/png" 
              ){
                $($($(tr).get(i)).find(".temple_paraghap1_img_address_valid")[0]).html("");
              }else{
                checkValid = false;
                $($($(tr).get(i)).find(".temple_paraghap1_img_address_valid")[0]).html("กรุณาเลือกไฟล์เฉพาะประเภท .jpg หรือ .png เท่านั้น");
              }
            }
               
          }


          $($($(tr).get(i)).find(".temple_paraghap1_detail")[0]).val($($($(tr).get(i)).find(".temple_paraghap1_detail_mask")[0]).summernote("code") ? $($($(tr).get(i)).find(".temple_paraghap1_detail_mask")[0]).summernote("code") : "");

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

  function deleteRow(e){
    $($(e).parent().parent()).remove();
    let numberRow = $(".numberRow");

    for(let i = 0;i<numberRow.length;i++){
      $(numberRow.get(i)).html(i+1);
      $($($(numberRow.get(i)).parent()).find(".temple_id")).attr("name","id["+i+"]");
      $($($(numberRow.get(i)).parent()).find(".temple_paraghap1_topic")).attr("name","temple_paraghap1_topic["+i+"]");
      $($($(numberRow.get(i)).parent()).find(".temple_paraghap1_detail")).attr("name","temple_paraghap1_detail["+i+"]");
      $($($(numberRow.get(i)).parent()).find(".temple_paraghap1_img_address")).attr("name","temple_paraghap1_img_address["+i+"]");
      
    }
  }


@endsection