{{-- <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">

        <!-- Styles -->
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">

        <!-- Scripts -->
        <script src="{{ asset('js/app.js') }}" defer></script>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html> --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<!-- Basic -->

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <!-- Site Metas -->
    <title>{{ config('app.name', 'timing') }}</title>
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- Site Icons -->
    <link rel="shortcut icon" href="#" type="image/x-icon" />
    <link rel="apple-touch-icon" href="#" />
    <link rel="icon" type="image/x-icon" href="{{isset($system_logo_ico_img_address) ? ($system_logo_ico_img_address!="" ? url('storage/app/'.$system_logo_ico_img_address) : asset('images/logo.ico')) : asset('images/logo.ico')}}">
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{asset('library/currency-exchange/css/bootstrap.min.css')}}" />
    <!-- Pogo Slider CSS -->
    <link rel="stylesheet" href="{{asset('library/currency-exchange/css/pogo-slider.min.css')}}" />
    <!-- Site CSS -->
    <link rel="stylesheet" href="{{asset('library/currency-exchange/css/style.css')}}" />
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="{{asset('library/currency-exchange/css/responsive.css')}}" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{asset('library/currency-exchange/css/custom.css')}}" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{asset('css/timeline.css')}}" />
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{asset('css/gallery.scss')}}" />
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <link rel="stylesheet" href="{{asset('library/DataTables-master/media/css/jquery.dataTables.min.css')}}" />

    <link rel="stylesheet" href="{{asset('css/golbal.css')}}" />
    <style>
        @font-face {
            font-family: "Kanit-Light";
            src:url("{{asset('fonts/Kanit_Light.ttf')}}");
        }

        *:not(i){
            font-family: "Kanit-Light" !important;
        }
    </style>
</head>

<body id="home" data-spy="scroll" data-target="#navbar-wd" data-offset="98">
    <div id="preloader">
        <div class="loader">
            <img src="{{asset('library/currency-exchange/images/loader.gif')}}" alt="#" />
        </div>
    </div>
    <header class="top-header">
        <div class="header_top">
            
            <div class="container">
                <div class="row">
                    <div class="logo_section">
                        <a class="navbar-brand" href="{{route('index')}}"><img width="80px" src="{{isset($home_logo_main_img_address) ? ($home_logo_main_img_address!="" ? url('storage/app/'.$home_logo_main_img_address) : asset('images/logo.png')) : asset('images/logo.png')}}" alt="image"> พุทธสถานไท่หมิง</a>
                    </div>
                    <div class="site_information">
                        <ul>
                            <li><a href="mailto:exchang@gmail.com"><img src="{{asset('library/currency-exchange/images/mail_icon.png')}}" alt="#" />{{isset($home_Email) ? $home_Email : "timingfotang@gmail.com"}}</a></li>
                            <li><a href="tel:exchang@gmail.com"><img src="{{asset('library/currency-exchange/images/phone_icon.png')}}" alt="#" />{{isset($home_Tel) ? $home_Tel : "0999999999"}}</a></li>
                            <li><a class="join_bt" href="{{route('temple')}}">เข้าชมพุทธสถาน</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        
        </div>
        <div class="header_bottom">
          <div class="container">
            <div class="col-sm-12">
                <div class="menu_orange_section" style="background: #ffe70e;">
                   <nav class="navbar header-nav navbar-expand-lg"> 
                     <div class="menu_section">
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-wd" aria-controls="navbar-wd" aria-expanded="false" aria-label="Toggle navigation">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end" id="navbar-wd">
                    <ul class="navbar-nav">
                        <li><a class="nav-link {{$route == "index" ? "active" : ""}}" href="{{route('index')}}">หน้าหลัก</a></li>
                        <li><a class="nav-link {{$route == "temple" ? "active" : ""}}" href="{{route('temple')}}">พุทธสถานไท่หมิง</a></li>
                        <li><a class="nav-link" target="_blank" href="https://wlf.or.th/th/">มูลนิธิแสงธรรมส่องหล้า</a></li>
                        <li><a class="nav-link" href="{{route('contact')}}">ร่วมบริจาคสร้างพุทธสถาน</a></li>

                    </ul>
                </div>
                     </div>
                 </nav>
                 
                </div>
            </div>
          </div>
        </div>
        
    </header>
    
	@yield('content')
    <!-- Start Footer -->
    <footer class="footer-box">
        <div class="container">
            <div class="row">
               <div class="col-md-12 white_fonts">
                    <div class="row">
                        <div class="col-sm-6 col-md-6 col-lg-3">
                            <div class="full">
                                <img class="img-responsive" width="80px" src="{{isset($home_logo_main_img_address) ? ($home_logo_main_img_address!="" ? url('storage/app/'.$home_logo_main_img_address) : asset('images/logo.png')) : asset('images/logo.png')}}" alt="image"> พุทธสถานไท่หมิง
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-3">
                            <div class="full">
                                <h3>เมนู</h3>
                            </div>
                            <div class="full">
                                <ul class="menu_footer">
                                    <li><a href="{{route('index')}}">> หน้าหลัก</a></li>
                                    <li><a href="{{route('temple')}}">> พุทธสถานไท่หมิง</a></li>
                                    <li><a href="https://wlf.or.th/th/">> มูลนิธิแสงธรรมส่องหล้า</a></li>
                                    <li><a href="{{route('contact')}}">> ร่วมบริจาคสร้างพุทธสถาน</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-3">
                            <div class="full">
                                <div class="footer_blog full white_fonts">
                                    <h3>{{isset($home_Foot_col3_topic) ? $home_Foot_col3_topic : "พุทธสถานไท่หมิง"}}</h3>
                                    <p>{{isset($home_Foot_col3_detail) ? $home_Foot_col3_detail : "ร่วมเป็นส่วนหนึ่งของการสร้างพุทธสถานเพื่อ เป็นสถานที่กล่อมเกลาจิตใจผู้คนให้ดีงาม เผยแพร่หลักธรรมพระธรรมคำสอนของพระศาสดาทั้งห้า ฟื้นฟูขนบธรรมเนียมและวัฒนธรรมที่ดีงาม"}}</p>
                                    <div class="newsletter_form">
                                        <button onclick="window.open('{{route('contact')}}','_self');">ร่วมบริจาคสร้างพุทธสถาน</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-3">
                            <div class="full">
                                <div class="footer_blog full white_fonts">
                             <h3>ติดต่อ</h3>
                             <ul class="full">
                               <li><img src="{{asset('library/currency-exchange/images/i5.png')}}"><span>{{isset($home_Foot_col4_address) ? $home_Foot_col4_address : ""}}</span></li>
                               <li><img src="{{asset('library/currency-exchange/images/i6.png')}}"><span>{{isset($home_Email) ? $home_Email : "timingfotang@gmail.com"}}</span></li>
                               <li><img src="{{asset('library/currency-exchange/images/i7.png')}}"><span>{{isset($home_Tel) ? $home_Tel : "0999999999"}}</span></li>
                             </ul>
                         </div>
                            </div>
                        </div>
					</div>
                </div>
			 </div>
        </div>
    </footer>
    <!-- End Footer -->

    <div class="footer_bottom">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <p class="crp">© Copyrights 2021 design by timingfotung.com</p>
                </div>
            </div>
        </div>
    </div>

    <a href="#" id="scroll-to-top" class="hvr-radial-out"><i class="fa fa-angle-up"></i></a>

    <!-- ALL JS FILES -->
    <script src="{{asset('library/currency-exchange/js/jquery.min.js')}}"></script>
	<script src="{{asset('library/currency-exchange/js/popper.min.js')}}"></script>
    <script src="{{asset('library/currency-exchange/js/bootstrap.min.js')}}"></script>
    <!-- ALL PLUGINS -->
    <script src="{{asset('library/currency-exchange/js/jquery.magnific-popup.min.js')}}"></script>
    <script src="{{asset('library/currency-exchange/js/jquery.pogo-slider.min.js')}}"></script>
    <script src="{{asset('library/currency-exchange/js/slider-index.js')}}"></script>
    <script src="{{asset('library/currency-exchange/js/smoothscroll.js')}}"></script>
    <script src="{{asset('library/currency-exchange/js/form-validator.min.js')}}"></script>
    <script src="{{asset('library/currency-exchange/js/contact-form-script.js')}}"></script>
    <script src="{{asset('library/currency-exchange/js/isotope.min.js')}}"></script>
    <script src="{{asset('library/currency-exchange/js/images-loded.min.js')}}"></script>
    <script src="{{asset('library/currency-exchange/js/custom.js')}}"></script>
    <script src="{{asset('js/gallery.js')}}"></script>
    <script src="{{asset('library/DataTables-master/media/js/jquery.dataTables.min.js')}}"></script>

    <script>
	/* counter js */

(function ($) {
   
	$.fn.countTo = function (options) {
		options = options || {};
		
		return $(this).each(function () {
			// set options for current element
			var settings = $.extend({}, $.fn.countTo.defaults, {
				from:            $(this).data('from'),
				to:              $(this).data('to'),
				speed:           $(this).data('speed'),
				refreshInterval: $(this).data('refresh-interval'),
				decimals:        $(this).data('decimals')
			}, options);
			
			// how many times to update the value, and how much to increment the value on each update
			var loops = Math.ceil(settings.speed / settings.refreshInterval),
				increment = (settings.to - settings.from) / loops;
			
			// references & variables that will change with each update
			var self = this,
				$self = $(this),
				loopCount = 0,
				value = settings.from,
				data = $self.data('countTo') || {};
			
			$self.data('countTo', data);
			
			// if an existing interval can be found, clear it first
			if (data.interval) {
				clearInterval(data.interval);
			}
			data.interval = setInterval(updateTimer, settings.refreshInterval);
			
			// initialize the element with the starting value
			render(value);
			
			function updateTimer() {
				value += increment;
				loopCount++;
				
				render(value);
				
				if (typeof(settings.onUpdate) == 'function') {
					settings.onUpdate.call(self, value);
				}
				
				if (loopCount >= loops) {
					// remove the interval
					$self.removeData('countTo');
					clearInterval(data.interval);
					value = settings.to;
					
					if (typeof(settings.onComplete) == 'function') {
						settings.onComplete.call(self, value);
					}
				}
			}
			
			function render(value) {
				var formattedValue = settings.formatter.call(self, value, settings);
				$self.html(formattedValue);
			}
		});
	};
	
	$.fn.countTo.defaults = {
		from: 0,               // the number the element should start at
		to: 0,                 // the number the element should end at
		speed: 1000,           // how long it should take to count between the target numbers
		refreshInterval: 100,  // how often the element should be updated
		decimals: 0,           // the number of decimal places to show
		formatter: formatter,  // handler for formatting the value before rendering
		onUpdate: null,        // callback method for every time the element is updated
		onComplete: null       // callback method for when the element finishes updating
	};
	
	function formatter(value, settings) {
		return value.toFixed(settings.decimals);
	}
}(jQuery));

jQuery(function ($) {
  // custom formatting example
  $('.count-number').data('countToOptions', {
	formatter: function (value, options) {
	  return value.toFixed(options.decimals).replace(/\B(?=(?:\d{3})+(?!\d))/g, ',');
	}
  });
  
  // start all the timers
  $('.timer').each(count);  
  
  function count(options) {
	var $this = $(this);
	options = $.extend({}, options || {}, $this.data('countToOptions') || {});
	$this.countTo(options);
  }
    $( document ).ready(function() {
        @yield('script')
    });
    
});
    @yield('scriptFn')
	</script>
</body>

</html>