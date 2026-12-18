@extends('admin.admin_template')
@section('content')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="#">แก้ไขหน้าพุทธสถานไท่หมิง หน้าบ้าน</a></li>
    <li class="breadcrumb-item active" aria-current="page">ส่วนตารางแสดงรูปการก่อสร้าง</li>
  </ol>
</nav>
<div class="card">
  <div class="card-body">
    <h5 class="card-title">ส่วนตารางแสดงรูปการก่อสร้าง</h5>
    <form id="formComponent" action="{{route('updateTempleParaghap3Page')}}" method="post" enctype="multipart/form-data">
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
              <label for="temple_paraghap3_main_topic" class="form-label">หัวข้อหลัก</label>
              <input type="text" value="{{$temple_build_update_topic}}" class="form-control temple_paraghap3_main_topic" name="temple_paraghap3_main_topic" placeholder="ระบุหัวข้อหลัก">
              <div class="invalid-feedback d-block temple_paraghap3_main_topic_valid"></div>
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
              </tbody>
            </table>
            <button type="button" class="btn btn-primary btn-sm btn-block" id="addRow">เพิ่ม หัวข้อ</button>
          </div>
          <div class="form-group col-12 d-flex justify-content-center mt-5">
            <button type="button" class="btn btn-success mr-3" id="saveBtn">บันทึก</button>
            <button type="button" class="btn btn-secondary" id="clearForm">ล้างค่า</button>
          </div>
        </div>
    </form>





    <table id="tableImage" class="display">
        <thead>
            <tr class="text-center">
                <th with="10%">ลำดับ</th>
                <th with="20%">หัวข้อ</th>
                <th with="50%">รายละเอียด</th>
                <th with="20%"></th>
            </tr>
        </thead>
        <tbody>
            @for ($i=0;$i<count($build_update);$i++)
              <tr>
                  <td class="text-center">{{$i+1}}</td>
                  <td>{{$build_update[$i]->topic}}</td>
                  <td>{{$build_update[$i]->detail}}</td>
                  <td>
                    <button type="button" class="btn btn-info" 
                        onclick="openModalImg('{{$build_update[$i]->topic}}',[
                          @for ($j=0;$j<count($build_update[$i]->build_update_img);$j++)
                            <?php 
                              echo "'".url('storage/app/'.$build_update[$i]->build_update_img[$j]->detail)."',";
                            ?>
                          @endfor
                        ])"
                    >รูปภาพ</button>
                    <button type="button" class="btn btn-danger" onclick="deleteItem('{{route('deleteTempleParaghap3Page')}}',{{$build_update[$i]->id}})">ลบรายการ</button>
                  </td>
              </tr>
            @endfor
        </tbody>
    </table>




  </div>
</div>


<div class="modal fade" id="imgModal" tabindex="-1" role="dialog" aria-labelledby="confrimFormModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-12">
            <h5 class="modal-title" id="imgModalTopic"></h5>
            <div id="imgModalItem" class="row"></div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" data-dismiss="modal">ตกลง</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="showImgModal" tabindex="-1" role="dialog" aria-labelledby="confrimFormModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-12" id="showImgModalItem">
           
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" data-dismiss="modal">ตกลง</button>
      </div>
    </div>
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

     $('#tableImage').DataTable({
       "language": {
                      "emptyTable": "ไม่มีข้อมูลในตาราง",
                      "info": "แสดง _START_ ถึง _END_ จาก _TOTAL_ แถว",
                      "infoFiltered": "(กรองข้อมูล _MAX_ ทุกแถว)",
                      "infoThousands": ",",
                      "lengthMenu": "แสดง _MENU_ แถว",
                      "loadingRecords": "กำลังโหลดข้อมูล...",
                      "processing": "กำลังดำเนินการ...",
                      "zeroRecords": "ไม่พบข้อมูล",
                      "paginate": {
                          "first": "หน้าแรก",
                          "previous": "ก่อนหน้า",
                          "next": "ถัดไป",
                          "last": "หน้าสุดท้าย"
                      },
                      "aria": {
                          "sortAscending": ": เปิดใช้งานการเรียงข้อมูลจากน้อยไปมาก",
                          "sortDescending": ": เปิดใช้งานการเรียงข้อมูลจากมากไปน้อย"
                      },
                      "autoFill": {
                          "cancel": "ยกเลิก",
                          "fill": "กรอกทุกช่องด้วย",
                          "fillHorizontal": "กรอกตามแนวนอน",
                          "fillVertical": "กรอกตามแนวตั้ง"
                      },
                      "buttons": {
                          "collection": "ชุดข้อมูล",
                          "colvis": "การมองเห็นคอลัมน์",
                          "colvisRestore": "เรียกคืนการมองเห็น",
                          "copy": "คัดลอก",
                          "copyKeys": "กดปุ่ม Ctrl หรือ Command + C เพื่อคัดลอกข้อมูลบนตารางไปยัง Clipboard ที่เครื่องของคุณ",
                          "copySuccess": {
                              "_": "คัดลอกช้อมูลแล้ว จำนวน %ds แถว",
                              "1": "คัดลอกข้อมูลแล้ว จำนวน 1 แถว"
                          },
                          "copyTitle": "คัดลอกไปยังคลิปบอร์ด",
                          "csv": "CSV",
                          "excel": "Excel",
                          "pageLength": {
                              "_": "แสดงข้อมูล %d แถว",
                              "-1": "แสดงข้อมูลทั้งหมด"
                          },
                          "pdf": "PDF",
                          "print": "สั่งพิมพ์"
                      },
                      "infoEmpty": "แสดงทั้งหมด 0 to 0 of 0 รายการ",
                      "search": "ค้นหา :",
                      "thousands": ",",
                      "datetime": {
                          "amPm": [
                              "เที่ยงวัน",
                              "เที่ยงคืน"
                          ],
                          "hours": "ชั่วโมง",
                          "minutes": "นาที",
                          "months": {
                              "0": "มกราคม",
                              "1": "กุมภาพันธ์",
                              "10": "พฤศจิกายน",
                              "11": "ธันวาคม",
                              "2": "มีนาคม",
                              "3": "เมษายน",
                              "4": "พฤษภาคม",
                              "5": "มิถุนายน",
                              "6": "กรกฎาคม",
                              "7": "สิงหาคม",
                              "8": "กันยายน",
                              "9": "ตุลาคม"
                          },
                          "next": "ถัดไป",
                          "previous": "ก่อนกน้า",
                          "seconds": "วินาที",
                          "unknown": "ไม่ทราบ",
                          "weekdays": [
                              "วันอาทิตย์",
                              "วันจันทร์",
                              "วันอังคาร",
                              "วันพุธ",
                              "วันพฤหัส",
                              "วันศุกร์",
                              "วันเสาร์"
                          ]
                      },
                      "decimal": "จุดทศนิยม",
                      "editor": {
                          "close": "ปิด",
                          "create": {
                              "button": "สร้าง",
                              "submit": "สร้างข้อมูล",
                              "title": "สร้างข้อมูลใหม่"
                          },
                          "edit": {
                              "button": "แก้ไข",
                              "submit": "บันทึก",
                              "title": "แก้ไขข้อมูล"
                          },
                          "error": {
                              "system": "เกิดข้อผิดพลาดของระบบ (&lt;a target=\"\\\" rel=\"nofollow\" href=\"\\\"&gt;ดูข้อมูลเพิ่มเติม)."
                          },
                          "remove": {
                              "button": "ลบ",
                              "submit": "ลบข้อมูล",
                              "title": "ลบข้อมูล",
                              "confirm": {
                                  "_": "คุณแน่ใจที่จะลบข้อมูล %d รายการนี้ หรือไม่?",
                                  "1": "คุณแน่ใจที่จะลบข้อมูลรายการนี้ หรือไม่?"
                              }
                          },
                          "multi": {
                              "restore": "ยกเลิกการแก้ไข"
                          }
                      },
                      "searchBuilder": {
                          "add": "เพิ่มเงื่อนไข",
                          "clearAll": "ยกเลิกทั้งหมด",
                          "condition": "เงื่อนไข",
                          "data": "ข้อมูล",
                          "deleteTitle": "ลบเงื่อนไขการกรอง"
                      },
                      "select": {
                          "cells": {
                              "1": "เลือก 1 cell",
                              "_": "เลือก %d cells"
                          },
                          "columns": {
                              "1": "เลือก 1 column",
                              "_": "เลือก %d columns"
                          }
                      }
                  }  
     });
     $("#addRow").click(()=>{
      $("#tbodyRow").append(`
          <tr>
            <td class="text-center numberRow">`+($("#tbodyRow").children().length+1)+`</td>
            <td >
              <input type="hidden" class="timeline_id" value="" name="id[`+($("#tbodyRow").children().length)+`]"/>
              <label for="temple_paraghap3_topic" class="form-label">หัวข้อ</label>
              <input placeholder="ระบุหัวข้อ" type="text" class="form-control temple_paraghap3_topic" name="temple_paraghap3_topic[`+($("#tbodyRow").children().length)+`]">
              <div class="invalid-feedback d-block temple_paraghap3_topic_valid"></div>
              <br/>
              <label for="temple_paraghap3_detail" class="form-label">รายละเอียด</label>
              <input placeholder="ระบุรายละเอียดหรือวันที่" type="text" class="form-control temple_paraghap3_detail" name="temple_paraghap3_detail[`+($("#tbodyRow").children().length)+`]">
              <div class="invalid-feedback d-block temple_paraghap3_detail_valid"></div>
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
      if($(".temple_paraghap3_topic").length){

        
          if(!$($(".temple_paraghap3_main_topic").get(0)).val().trim()){
            checkValid = false;
            $($(".temple_paraghap3_main_topic_valid").get(0)).html("กรุณาระบุหัวข้อหลัก");
          }else{
            $($(".temple_paraghap3_main_topic_valid").get(0)).html("");
          }
         for(let i = 0;i<tr.length;i++){
            if($($(tr).get(i)).find(".temple_paraghap3_topic").length){
              if(!$($($(tr).get(i)).find(".temple_paraghap3_topic")[0]).val().trim()){
                checkValid = false;
                $($($(tr).get(i)).find(".temple_paraghap3_topic_valid")[0]).html("กรุณาระบุหัวข้อ");
              }else{
                $($($(tr).get(i)).find(".temple_paraghap3_topic_valid")[0]).html("");
              }

              if(!$($($(tr).get(i)).find(".temple_paraghap3_detail")[0]).val().trim()){
                checkValid = false;
                $($($(tr).get(i)).find(".temple_paraghap3_detail_valid")[0]).html("กรุณาระบุรายละเอียดหรือวันที่");
              }else{
                $($($(tr).get(i)).find(".temple_paraghap3_detail_valid")[0]).html("");
              }

              
              if($($($(tr).get(i)).find(".buildImg")).length){
                let statusCkFileRequire = true;
                let statusCkFileType = true;
                for(let j = 0;j<$($($(tr).get(i)).find(".buildImg")).length;j++){
                  if(!$($($($(tr).get(i)).find(".buildImg")).get(j)).val()){
                    checkValid = false;
                    statusCkFileRequire = false;
                  }
                  if($($($($(tr).get(i)).find(".buildImg")).get(j)).val()){
                    if(
                      !($($($($(tr).get(i)).find(".buildImg")).get(j)).prop('files')[0].type == "image/jpeg" ||
                      $($($($(tr).get(i)).find(".buildImg")).get(j)).prop('files')[0].type == "image/png" )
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
                if($($($(tr).get(i)).find(".buildImgOld")).length==0){
                  checkValid = false;
                  $($($(tr).get(i)).find(".rowImg_valid")[0]).html("กรุณาระบุรูปภาพ อย่างน้อย 1 รูป");
                }else{
                   $($($(tr).get(i)).find(".rowImg_valid")[0]).html("");
                }
              }
            }
            
         }
      }

      //if(tr.length){
        if(checkValid){
          $("#confrimFormModal").modal("show");
        }
      //}else{
        //$("#alertModalLabel").html("กรุณาเพิ่มข้อมูลรายการอย่างน้อย 1 รายการ");
        //$("#alertModal").modal("show");
      //}

    });

  });

  function addRowImg(element,numArray){
    $($($(element).parent().parent()).find('.rowImg')).append(`
      <div>
        <br/>
        <input style="display:inline-block;width:49%" type="file" class="form-control-file buildImg itemImg"  name="buildImg[`+numArray+`][`+$($($($(element).parent().parent()).find('.rowImg')).find('.itemImg')).length+`]">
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
      $($($(parent).find(".itemImg")).get(i)).attr("name","buildImg["+numList+"]["+i+"]")
    }
  }

  function deleteOldImg(element,numList){
    let parent = $($(element).parent().parent());
    $($(element).parent()).remove() 
    for(let i = 0;i<$($(parent).find(".itemImg")).length;i++){
      $($($(parent).find(".itemImg")).get(i)).attr("name","buildImgOld["+numList+"]["+i+"]")
    }

  }

  function deleteRow(element){
    $($(element).parent().parent()).remove();
    for(let i = 0;i<$("#tbodyRow > tr").length;i++){
      $($($($("#tbodyRow > tr").get(i)).find(".numberRow"))[0]).html(i+1);
      $($($($("#tbodyRow > tr").get(i)).find(".timeline_id"))[0]).attr("name","id["+i+"]")
      $($($($("#tbodyRow > tr").get(i)).find(".temple_paraghap3_topic"))[0]).attr("name","temple_paraghap3_topic["+i+"]")
      $($($($("#tbodyRow > tr").get(i)).find(".temple_paraghap3_detail"))[0]).attr("name","temple_paraghap3_detail["+i+"]")
      for(let j = 0;j<$($($("#tbodyRow > tr").get(i)).find(".buildImg")).length;j++){
        $($($($("#tbodyRow > tr").get(i)).find(".buildImg")).get(j)).attr("name","buildImg["+i+"]["+j+"]")
      }
      for(let j = 0;j<$($($("#tbodyRow > tr").get(i)).find(".buildImgOld")).length;j++){
        $($($($("#tbodyRow > tr").get(i)).find(".buildImgOld")).get(j)).attr("name","buildImgOld["+i+"]["+j+"]")
      }
    }
  }

  function openModalImg(topic,imgArray){
    $("#imgModalTopic").html(topic);
    let imgHtml = "";
    for(let i = 0;i<imgArray.length;i++){
      imgHtml += `<img class="col-2" src="`+imgArray[i]+`" style="width:100%" onclick="openMadalShowImg('`+imgArray[i]+`')"/>`;
    }
    $("#imgModalItem").html(imgHtml);
    $("#imgModal").modal('show');
  }

  function openMadalShowImg(img){
    $("#showImgModalItem").html(`<img src="`+img+`" style="width:100%" />`);
    $("#showImgModal").modal('show');
  }

  function deleteItem(url,id){
    $("#modalDeleteForm").attr("action",url);
    $("#modalDeleteForm_id").attr("value",id);
    $("#confrimDeleteFormModal").modal('show');
  }
@endsection