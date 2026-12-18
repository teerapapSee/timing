@extends('layouts.app')
@section('content')
    <div class="ulockd-home-slider">
        <div class="container-fluid">
            @if($home_slide_main_img_address_show)
            <div class="row">
                <div class="pogoSlider" id="js-main-slider">
                    @if(count($slideImg))
                        @foreach ($slideImg as $item)
                            @if($loop->index==0)
                            <div class="pogoSlider-slide" style="background-image:url({{$item->status_image_in_local ? $item->image_url_in_local : url('storage/app/'.$item->detail)}});">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="slide_text white_fonts">
                                                <h6 style="font-size:80px;">โครงการก่อสร้าง<br><strong>พุทธสถานไท่หมิง</strong></h6>
                                                <br>
                                                <a class="start_exchange_bt" href="{{route('temple')}}" style="width: 240px;">รายละเอียดโครงการ ></a>
                                                <br><br><br>
                                                <a class="start_exchange_bt" href="{{route('contact')}}" style="width: 280px;">ร่วมบริจาคสร้างพุทธสถาน ></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @else
                            <div class="pogoSlider-slide" style="background-image:url({{$item->status_image_in_local ? $item->image_url_in_local : url('storage/app/'.$item->detail)}});">
                            </div>
                            @endif
                        @endforeach
                    @else
                    <div class="pogoSlider-slide" style="background-image:url({{asset('images/slide1.jpg')}});">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="slide_text white_fonts">
                                        <h6 style="font-size:80px;">โครงการก่อสร้าง<br><strong>พุทธสถานไท่หมิง</strong></h6>
                                        <br>
                                        <a class="start_exchange_bt" href="{{route('temple')}}" style="width: 240px;">รายละเอียดโครงการ ></a>
                                        <br><br><br>
                                        <a class="start_exchange_bt" href="{{route('temple')}}" style="width: 280px;">ร่วมบริจาคสร้างพุทธสถาน ></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="pogoSlider-slide" style="background-image:url({{asset('images/slide2.jpg')}});">
                    </div>
                    @endif
                </div>
                <!-- .pogoSlider -->
            </div>
            @endif
        </div>
    </div>
    <!-- End Banner -->
    @if($home_paraghap_2_topic_show)
	<!-- section -->
    <div class="section">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="full text_align_right_img">
                        <img src="{{asset('images/fotung.png')}}" alt="#" width="700"/>
                    </div>
                </div>
                <div class="col-md-6 layout_padding">
                    <div class="full paddding_left_15">
                        <div class="heading_main text_align_left">
						   <h2>{{isset($home_paraghap_2_topic) ? $home_paraghap_2_topic : "สถานธรรม คืออะไร ?"}}</h2>	
                        </div>
                    </div>
                    <div class="full paddding_left_15">
                        <?php echo isset($home_paraghap_2_detail) ? html_entity_decode($home_paraghap_2_detail) : "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum" ?>
                    </div>
                    <div class="full paddding_left_15">
                        <a class="main_bt" href="{{route('temple')}}">เพิ่มเติม ></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
	<!-- end section -->
    @endif
    @if($home_paraghap_3_topic_show)
    <!-- section -->
    <div class="section layout_padding">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="full">
                        <div class="heading_main text_align_center">
                           <h2>{{isset($home_paraghap_3_topic) ? $home_paraghap_3_topic : "กิจกรรมของสถานธรรม"}}</h2>	  
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="full services_blog">
                       <img class="img-responsive" src="{{isset($home_paraghap_3_card1_img_address) ? url('storage/app/'.$home_paraghap_3_card1_img_address) : asset('images/card1.jpg')}}" alt="#" />
                       <h4>{{isset($home_paraghap_3_card1_topic) ? $home_paraghap_3_card1_topic : "ไหว้พระ สวดมนต์"}}</h4>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="full services_blog">
                        <img class="img-responsive" src="{{isset($home_paraghap_3_card2_img_address) ? url('storage/app/'.$home_paraghap_3_card2_img_address) : asset('images/card2.jpg')}}" alt="#" />
                        <h4>{{isset($home_paraghap_3_card2_topic) ? $home_paraghap_3_card2_topic : "ศึกษาหลักธรรม"}}</h4>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="full services_blog">
                        <img class="img-responsive" src="{{isset($home_paraghap_3_card3_img_address) ? url('storage/app/'.$home_paraghap_3_card3_img_address) : asset('images/card3.jpg')}}" alt="#" />
                        <h4>{{isset($home_paraghap_3_card3_topic) ? $home_paraghap_3_card3_topic : "ท่องพระสูตรอริยเจ้า"}}</h4>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="full services_blog">
                        <img class="img-responsive" src="{{isset($home_paraghap_3_card4_img_address) ? url('storage/app/'.$home_paraghap_3_card4_img_address) : asset('images/card4.jpg')}}" alt="#" />
                        <h4>{{isset($home_paraghap_3_card4_topic) ? $home_paraghap_3_card4_topic : "ช่วยเหลือผู้ประสบภัยพิบัติ"}}</h4>
                    </div>
                </div>
            </div>
            <div class="row margin-top_30">
                <div class="col-sm-12">
                    <div class="full">
                        <div class="center">
                            <a class="main_bt" href="{{route('temple')}}">เพิ่มเติม ></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end section -->
    @endif
@endsection
@section('script')
@endsection