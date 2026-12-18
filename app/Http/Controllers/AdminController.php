<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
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
            if (Auth::check()) {
                return redirect()->route('admin_dashboard');
            }else{
                $data['iconBrowser'] = DB::table('single_page_font as sf')
                    ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                    ->select( DB::raw( 'sfd.field,sfd.detail' ))
                    ->where( DB::raw( 'sf.pageKey' ), 'home')
                    ->where( DB::raw( 'sfd.field' ), 'system_logo_ico_img_address')
                    ->first();
                $data['iconMain'] = DB::table('single_page_font as sf')
                    ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                    ->select( DB::raw( 'sfd.field,sfd.detail' ))
                    ->where( DB::raw( 'sf.pageKey' ), 'home')
                    ->where( DB::raw( 'sfd.field' ), 'home_logo_main_img_address')
                    ->first();
                return view('admin/admin_login',$data);
            }
       
    }

    public function dashboard()
    {
        $data["route"] = "admin_dashboard";
        $data["routeType"] = "main";
        if (Auth::check()) {
            $data['iconBrowser'] = DB::table('single_page_font as sf')
                    ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                    ->select( DB::raw( 'sfd.field,sfd.detail' ))
                    ->where( DB::raw( 'sf.pageKey' ), 'home')
                    ->where( DB::raw( 'sfd.field' ), 'system_logo_ico_img_address')
                    ->first();
            return view('admin/admin_dashboard',$data);
        }else{
            return redirect()->route('admin_login');
        }
    }
    
}
