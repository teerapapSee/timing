<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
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
            $data["route"] = "contact";
            $infor = DB::table('single_page_font as sf')
                    ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                    ->select( DB::raw( 'sfd.field,sfd.detail,sfd.display' ))
                    ->where( DB::raw( 'sf.pageKey' ), 'contact')
                    ->orWhere( DB::raw( 'sf.pageKey' ), 'home')
                    ->get();
            
            if(count($infor)){
                foreach($infor as $item){
                    $data[$item->field] = $item->detail;
                    $data[$item->field.'_display'] = $item->display;
                }
            }
            
            
            return view('contact',$data);
       
    }
}
