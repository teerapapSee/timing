<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
       
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        
        
            $data = [];
            $data["route"] = "index";
            $infor = DB::table('single_page_font as sf')
                    ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                    ->select( DB::raw( 'sfd.field,sfd.detail,sfd.display' ))
                    ->where( DB::raw( 'sf.pageKey' ), 'home')
                    ->get();
            $data['slideImg'] = DB::table('single_page_font as sf')
                    ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                    ->join('home_slide_img as hsi',  DB::raw( 'sfd.id' ), '=', DB::raw( 'hsi.single_page_font_detail_id' ))
                    ->select( DB::raw( 'hsi.id,hsi.detail,hsi.status_image_in_local,hsi.image_url_in_local' ))
                    ->where( DB::raw( 'sf.pageKey' ), 'home')
                    ->where( DB::raw( 'sfd.field' ), 'home_slide_main_img_address')
                    ->get();
            if(count($infor)){
                foreach($infor as $item){
                    $data[$item->field] = $item->detail;
                    $data[$item->field.'_display'] = $item->display;
                }
            }

            $data['home_slide_main_img_address_show'] = true;
            $data['home_slide_main_img_address_display'] = isset($data['home_slide_main_img_address_display']) ? $data['home_slide_main_img_address_display'] : null;
            if(!is_null($data['home_slide_main_img_address_display'])){
                if($data['home_slide_main_img_address_display'] == 0){
                    $data['home_slide_main_img_address_show'] = false;
                }
            }

            $data['home_paraghap_2_topic_show'] = true;
            $data['home_paraghap_2_topic_display'] = isset($data['home_paraghap_2_topic_display']) ? $data['home_paraghap_2_topic_display'] : null;
            if(!is_null($data['home_paraghap_2_topic_display'])){
                if($data['home_paraghap_2_topic_display'] == 0){
                    $data['home_paraghap_2_topic_show'] = false;
                }
            }


            $data['home_paraghap_3_topic_show'] = true;
            $data['home_paraghap_3_topic_display'] = isset($data['home_paraghap_3_topic_display']) ? $data['home_paraghap_3_topic_display'] : null;
            if(!is_null($data['home_paraghap_3_topic_display'])){
                if($data['home_paraghap_3_topic_display'] == 0){
                    $data['home_paraghap_3_topic_show'] = false;
                }
            }
            
            return view('home',$data);


       
    }
}
