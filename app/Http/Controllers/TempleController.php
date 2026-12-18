<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\Facades\DB;

class TempleController extends Controller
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
            $data["route"] = "temple";
            $infor = DB::table('single_page_font as sf')
                    ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                    ->select( DB::raw( 'sfd.field,sfd.detail,sfd.display' ))
                    ->where( DB::raw( 'sf.pageKey' ), 'temple')
                    ->orWhere( DB::raw( 'sf.pageKey' ), 'home')
                    ->get();
            
            if(count($infor)){
                foreach($infor as $item){
                    $data[$item->field] = $item->detail;
                    $data[$item->field.'_display'] = $item->display;
                }
            }
            $data["paragraph"] = [];
            if(!isset($data["temple_paraghap1"])){
                $data["paragraph"]  = DB::table('temple_paraghap1')
                                      ->get();
            }


            $data['timeline'] = DB::table('single_page_font as sf')
                                ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                                ->join('temple_timeline as hsi',  DB::raw( 'sfd.id' ), '=', DB::raw( 'hsi.single_page_font_detail_id' ))
                                ->select( DB::raw( 'hsi.id,hsi.topic,hsi.dateText' ))
                                ->where( DB::raw( 'sf.pageKey' ), 'temple')
                                ->where( DB::raw( 'sfd.field' ), 'temple_timeline')
                                ->get();
            for($i = 0;$i<count($data['timeline']);$i++){
                $data['timeline'][$i]->timeline_img =  DB::table('temple_timeline_img as ttm')
                                                        ->select( DB::raw( '*' ))
                                                        ->where( DB::raw( 'ttm.temple_timeline_id' ), $data['timeline'][$i]->id)
                                                        ->get();
            }

            $data['build_update'] = DB::table('single_page_font as sf')
                                ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                                ->join('temple_build_update as hsi',  DB::raw( 'sfd.id' ), '=', DB::raw( 'hsi.single_page_font_detail_id' ))
                                ->select( DB::raw( 'hsi.id,hsi.topic,hsi.detail' ))
                                ->where( DB::raw( 'sf.pageKey' ), 'temple')
                                ->where( DB::raw( 'sfd.field' ), 'temple_build_update')
                                ->get();
            for($i = 0;$i<count($data['build_update']);$i++){
                $data['build_update'][$i]->build_update_img =  DB::table('temple_build_update_img as ttm')
                                                        ->select( DB::raw( '*' ))
                                                        ->where( DB::raw( 'ttm.timing_build_update_id' ), $data['build_update'][$i]->id)
                                                        ->get();
            }
            $data['temple_paraghap1_show'] = true;
            $data['temple_paraghap1_display'] = isset($data['temple_paraghap1_display']) ? $data['temple_paraghap1_display'] : null;
            if(!is_null($data['temple_paraghap1_display'])){
                if($data['temple_paraghap1_display'] == 0){
                    $data['temple_paraghap1_show'] = false;
                }
            }


            $data['temple_timeline_topic_show'] = true;
            $data['temple_timeline_topic_display'] = isset($data['temple_timeline_topic_display']) ? $data['temple_timeline_topic_display'] : null;
            if(!is_null($data['temple_timeline_topic_display'])){
                if($data['temple_timeline_topic_display'] == 0){
                    $data['temple_timeline_topic_show'] = false;
                }
            }


            $data['temple_build_update_topic_show'] = true;
            $data['temple_build_update_topic_display'] = isset($data['temple_build_update_topic_display']) ? $data['temple_build_update_topic_display'] : null;
            if(!is_null($data['temple_build_update_topic_display'])){
                if($data['temple_build_update_topic_display'] == 0){
                    $data['temple_build_update_topic_show'] = false;
                }
            }
            
            return view('temple',$data);
       
    }
}
