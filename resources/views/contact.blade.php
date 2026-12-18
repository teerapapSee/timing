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
                        <h3>ร่วมบริจาคสร้างพุทธสถาน</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="section layout_padding about_bg">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="full paddding_left_15">
                        <div class="heading_main text_align_left">
                           <h2>ช่องทางการรับบริจาค</h2>    
                        </div>
                    </div>
                    <div class="full paddding_left_15">
                        <p>สามารถแสกน คิวอาร์โค้ด เพื่อบริจาคสร้างพุทธสถานได้ หรือ พร้อมเพย์ เบอร์ 087-563-6817</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="full text_align_right_img">
                        <img src="{{asset('images/qrcode.jpg')}}" alt="#" width="100%"/>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="full paddding_left_15">
                        <p>สารถมารถโอนเงิน เพื่อบริจาคสร้างพุทธสถานได้ ที่เลขที่บัญชี 353-236647-5 ธนาคาร ไทยพาญิชย์ ชื่อบัญชี นางนิรมล สุธรรมเลิศ และ/หรือ น.ส.วไลวรรณ ยัพะราช</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="full text_align_right_img">
                        <img src="{{asset('images/bookbank.jpg')}}" alt="#" width="100%"/>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="full paddding_left_15">
                        <p>สามารถติดต่อผู้ประสานโครงการก่อสร้างพุทธสถานได้ที่เบอร์โทรดังรูป และเมื่อท่านบริจาคเงินแล้วโปรดส่งสลีปมาที่ <a target="_blank" style="color:#ffe70e" href="https://web.facebook.com/Taiming-Fotang-113438317800326">เพจ facebook</a></p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="full text_align_right_img">
                        <img src="{{asset('images/contact.jpg')}}" alt="#" width="100%"/>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="section layout_padding about_bg">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="full paddding_left_15">
                        <div class="heading_main text_align_left">
                           <h2>แผนที่พุทธสถานไท่หมิง</h2>    
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3877.1018927642685!2d100.63856331461996!3d13.651565390412383!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x311d5f97c07d12b5%3A0x917f8065e876055c!2z4LmA4LiX4Li14Lii4LiZ4LiL4Li04LiZIOC4qOC4o-C4teC4meC4hOC4o-C4tOC4meC4l-C4o-C5jCAo4Lie4Li44LiX4LiY4Liq4LiW4Liy4LiZ4LmE4LiX4LmI4Lir4Lih4Li04LiHKQ!5e0!3m2!1sth!2sth!4v1642006746220!5m2!1sth!2sth" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>








@endsection
@section('script')


@endsection
@section('scriptFn')
    
@endsection