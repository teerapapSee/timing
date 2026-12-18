@extends('layouts.app')
@section('content')
    <!-- Start Banner -->
    <div class="section inner_page_banner" style="
    background-image:url({{isset($temple_cover_img_address) ? url('storage/app/'.$temple_cover_img_address) : asset('images/slide2.jpg')}});
    background-repeat: no-repeat;
    background-attachment: fixed;
    background-position: center;">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="banner_title">
                        <h3>พุทธสถานไท่หมิง</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if($temple_paraghap1_show)
    @if(!count($paragraph))
    <div class="section layout_padding about_bg">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="full paddding_left_15">
                        <div class="heading_main text_align_left">
                           <h2>หัวข้อ 1</h2>    
                        </div>
                    </div>
                    <div class="full paddding_left_15">
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="full text_align_right_img">
                        <img src="{{asset('images/slide1.jpg')}}" alt="#" width="100%"/>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
        @for ($i=0;$i<count($paragraph);$i++)
            @if ($i%2==0)
    <div class="section layout_padding about_bg">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="full paddding_left_15">
                        <div class="heading_main text_align_left">
                           <h2>{{$paragraph[$i]->topic}}</h2>    
                        </div>
                    </div>
                    <div class="full paddding_left_15">
                        <?php echo html_entity_decode($paragraph[$i]->text_detail); ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="full text_align_right_img">
                    @if(!$paragraph[$i]->status_image_in_local)
                        <img src="{{url('storage/app/'.$paragraph[$i]->image_detail)}}" width="100%"/>
                    @else
                        <img src="{{$paragraph[$i]->image_url_in_local}}" width="100%"/>
                    @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
            @else
    <div class="section">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="full text_align_right_img">
                        @if(!$paragraph[$i]->status_image_in_local)
                            <img src="{{url('storage/app/'.$paragraph[$i]->image_detail)}}" width="100%"/>
                        @else
                            <img src="{{$paragraph[$i]->image_url_in_local}}" width="100%"/>
                        @endif
                    </div>
                </div>
                <div class="col-md-6 layout_padding">
                    <div class="full paddding_left_15">
                        <div class="heading_main text_align_left">
						   <h2>{{$paragraph[$i]->topic}}</h2>	
                        </div>
                    </div>
                    <div class="full paddding_left_15">
                        <?php echo html_entity_decode($paragraph[$i]->text_detail); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
            @endif
        @endfor
    @endif
    @endif
  
   




                
    @if($temple_timeline_topic_show)
    <div class="section layout_padding about_bg">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="full paddding_left_15">
                        <div class="heading_main text_align_left">
                           <h2><?php echo isset($temple_timeline_topic) ? $temple_timeline_topic : 'หัวข้อ งานพิธีสำคัญของสถานธรรม'; ?></h2>    
                        </div>
                    </div>
                    <div class="container">
                        <div class="timeline">
                            @if(count($timeline)==0)
                                <div class="timeline-row">
                                    <div class="timeline-time">
                                        เบิกหน้าดิน<small>วันที่ 10 พฤษจิกายน 2564</small>
                                    </div>
                                    <div class="timeline-content">
                                        <h4 style="color:#ffe70e">เบิกหน้าดิน</h4>
                                        <div class="gallery">
                                            <div class="img-w"><img src="{{asset('images/slide1.jpg')}}" alt="" /></div>
                                            <div class="img-w"><img src="{{asset('images/slide2.jpg')}}" alt="" /></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="timeline-row">
                                    <div class="timeline-time">
                                        ทอดผ้าป่า<small>วันที่ 10 พฤษจิกายน 2564</small>
                                    </div>
                                    <div class="timeline-content">
                                        <h4 style="color:#ffe70e">ทอดผ้าป่า</h4>
                                        <div class="gallery">
                                            <div class="img-w"><img src="{{asset('images/slide1.jpg')}}" alt="" /></div>
                                            <div class="img-w"><img src="{{asset('images/slide2.jpg')}}" alt="" /></div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                @for($i=0;$i<count($timeline);$i++)
                                    <div class="timeline-row">
                                        <div class="timeline-time">
                                            {{$timeline[$i]->topic}}<small>{{$timeline[$i]->dateText}}</small>
                                        </div>
                                        <div class="timeline-content">
                                            <h4 style="color:#ffe70e">{{$timeline[$i]->topic}}</h4>
                                            <div class="gallery">
                                                @for($j=0;$j<count($timeline[$i]->timeline_img);$j++)
                                                    <div class="img-w"><img src="{{url('storage/app/'.$timeline[$i]->timeline_img[$j]->detail)}}" alt="" /></div>
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                @endfor
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($temple_build_update_topic_show)
    <div class="section layout_padding about_bg">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="full paddding_left_15">
                        <div class="heading_main text_align_left">
                           <h2><?php echo isset($temple_build_update_topic) ? $temple_build_update_topic : 'หัวข้อ รูปภาพการก่อสร้างสถานธรรม'; ?></h2>    
                        </div>
                    </div>

                    <table id="tableImage" class="display">
                        <thead>
                            <tr class="text-center">
                                <th width="10%">ลำดับ</th>
                                <th width="20%">หัวข้อ</th>
                                <th width="50%">รายละเอียด</th>
                                <th width="20%"></th>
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
                                </td>
                            </tr>
                            @endfor
                            
                        </tbody>
                    </table>



                </div>
            </div>
        </div>
    </div>
    @endif


<div class="modal fade" id="imgModal" tabindex="-1" role="dialog" aria-labelledby="confrimFormModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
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

   

@endsection
@section('scriptFn')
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
@endsection