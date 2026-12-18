<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
class AdminEditHomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
       
    }

    public function pageEditLogoHomePage()
    {
        $data["route"] = "pageEditLogoHomePage";
        $data["routeType"] = "sub";
        if (Auth::check()) {
            $data['iconBrowser'] = DB::table('single_page_font as sf')
                    ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                    ->select( DB::raw( 'sfd.field,sfd.detail' ))
                    ->where( DB::raw( 'sf.pageKey' ), 'home')
                    ->where( DB::raw( 'sfd.field' ), 'system_logo_ico_img_address')
                    ->first();
            $infor = DB::table('single_page_font as sf')
                        ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                        ->select( DB::raw( 'sfd.field,sfd.detail' ))
                        ->where( DB::raw( 'sf.pageKey' ), 'home')
                        ->get();
            if(count($infor)){
                foreach($infor as $item){
                    $data[$item->field] = $item->detail;
                }
            }
            return view('admin/home_page/admin_edit_logo',$data);
        }else{
            return redirect()->route('admin_login');
        }
    }
    
    public function updateLogoHomePage(Request $request)
    {
        $status = true;
        try {
            DB::transaction(function () use ($request) {
                $dataUpdate = [];
                $data = DB::table('single_page_font')
                        ->select('id')
                        ->where('pageKey', 'home')
                        ->first();
                $id = null;
                if($data){
                    $id = $data->id;
                }else{
                    DB::table('single_page_font')->insert(['pageKey'=>'home']);
                    $id = DB::getPdo()->lastInsertId();
                }
                if($id){
                    $detail = DB::table('single_page_font_detail')
                            ->select('field','detail')
                            ->where('single_page_font_id', $id)
                            ->get();
                    $field = [];
                    if(count($detail)){
                        foreach($detail as $item){
                            $field[$item->field] = $item->detail;
                        }
                    }
                    if($request->file('home_logo_main_img_address')){
                        if(isset($field["home_logo_main_img_address"])){
                            if($field["home_logo_main_img_address"]){
                                Storage::delete('upload',$field["home_logo_main_img_address"]);
                            }
                        }
                        DB::table('single_page_font_detail')->where('single_page_font_id', $id)->where('field', 'home_logo_main_img_address')->delete();
                        $path = Storage::putFile('upload', $request->file('home_logo_main_img_address'));
                        array_push($dataUpdate,array(
                            'field' => 'home_logo_main_img_address',
                            'detail' => $path,
                            'single_page_font_id' => $id
                        ));
                    }
                    if($request->file('system_logo_ico_img_address')){
                        if(isset($field["system_logo_ico_img_address"])){
                            if($field["system_logo_ico_img_address"]){
                                Storage::delete('upload',$field["system_logo_ico_img_address"]);
                            }
                        }
                        DB::table('single_page_font_detail')->where('single_page_font_id', $id)->where('field', 'system_logo_ico_img_address')->delete();
                        $path = Storage::putFile('upload', $request->file('system_logo_ico_img_address'));
                        array_push($dataUpdate,array(
                            'field' => 'system_logo_ico_img_address',
                            'detail' => $path,
                            'single_page_font_id' => $id
                        ));
                    }
                    DB::table('single_page_font_detail')->insert($dataUpdate);
                }
            });
        } catch (\Exception $e) {
            $status = false;
        }
        return redirect('/admin/home/logo')->with('statusSave', $status ? 'success' : 'fail');
    }

    public function pageEditDetailHomePage()
    {
        $data["route"] = "pageEditDetailHomePage";
        $data["routeType"] = "sub";
        if (Auth::check()) {
            $data['iconBrowser'] = DB::table('single_page_font as sf')
                    ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                    ->select( DB::raw( 'sfd.field,sfd.detail' ))
                    ->where( DB::raw( 'sf.pageKey' ), 'home')
                    ->where( DB::raw( 'sfd.field' ), 'system_logo_ico_img_address')
                    ->first();
            $infor = DB::table('single_page_font as sf')
                        ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                        ->select( DB::raw( 'sfd.field,sfd.detail' ))
                        ->where( DB::raw( 'sf.pageKey' ), 'home')
                        ->get();
            if(count($infor)){
                foreach($infor as $item){
                    $data[$item->field] = $item->detail;
                }
            }
            return view('admin/home_page/admin_edit_detail',$data);
        }else{
            return redirect()->route('admin_login');
        }
    }

    public function updateDetailHomePage(Request $request)
    {
        $status = true;
        try {
            DB::transaction(function () use ($request) {
                $data = DB::table('single_page_font')
                        ->select('id')
                        ->where('pageKey', 'home')
                        ->first();
                $id = null;
                if($data){
                    $id = $data->id;
                }else{
                    DB::table('single_page_font')->insert(['pageKey'=>'home']);
                    $id = DB::getPdo()->lastInsertId();
                }
                if($id){
                    $detail = DB::table('single_page_font_detail')
                            ->select('field','detail')
                            ->where('single_page_font_id', $id)
                            ->get();
                    $field = [];
                    if(count($detail)){
                        foreach($detail as $item){
                            $field[$item->field] = $item->detail;
                        }
                    }
                    $dataUpdate = [];
                    DB::table('single_page_font_detail')
                    ->where('single_page_font_id', $id)
                    ->where('field', 'home_Email')
                    ->orWhere('field', 'home_Tel')
                    ->orWhere('field', 'home_Foot_col3_topic')
                    ->orWhere('field', 'home_Foot_col3_detail')
                    ->orWhere('field', 'home_Foot_col4_address')
                    ->delete();
                    array_push($dataUpdate,array(
                        'field' => 'home_Email',
                        'detail' => $request->input('home_Email'),
                        'single_page_font_id' => $id
                    ));
                    array_push($dataUpdate,array(
                        'field' => 'home_Tel',
                        'detail' => $request->input('home_Tel'),
                        'single_page_font_id' => $id
                    ));
                    array_push($dataUpdate,array(
                        'field' => 'home_Foot_col3_topic',
                        'detail' => $request->input('home_Foot_col3_topic'),
                        'single_page_font_id' => $id
                    ));
                    array_push($dataUpdate,array(
                        'field' => 'home_Foot_col3_detail',
                        'detail' => $request->input('home_Foot_col3_detail'),
                        'single_page_font_id' => $id
                    ));
                    array_push($dataUpdate,array(
                        'field' => 'home_Foot_col4_address',
                        'detail' => $request->input('home_Foot_col4_address'),
                        'single_page_font_id' => $id
                    ));
                }
                DB::table('single_page_font_detail')->insert($dataUpdate);
            });
        } catch (\Exception $e) {
            $status = false;
        }
        return redirect('/admin/home/detail')->with('statusSave', $status ? 'success' : 'fail');
    }

    public function pageEditHomePageSlide1()
    {
        $data["route"] = "pageEditHomePageSlide1";
        $data["routeType"] = "sub";
        if (Auth::check()) {
            $data['iconBrowser'] = DB::table('single_page_font as sf')
                    ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                    ->select( DB::raw( 'sfd.field,sfd.detail' ))
                    ->where( DB::raw( 'sf.pageKey' ), 'home')
                    ->where( DB::raw( 'sfd.field' ), 'system_logo_ico_img_address')
                    ->first();
            $display = DB::table('single_page_font as sf')
                                ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                                ->select( DB::raw( 'sfd.display' ))
                                ->where( DB::raw( 'sf.pageKey' ), 'home')
                                ->where( DB::raw( 'sfd.field' ), 'home_slide_main_img_address')
                                ->first();
            $data['display'] = is_null($display) ? 1 : (is_null($display->display) ? 1 : $display->display);
            $data['slideImg'] = DB::table('single_page_font as sf')
                                ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                                ->join('home_slide_img as hsi',  DB::raw( 'sfd.id' ), '=', DB::raw( 'hsi.single_page_font_detail_id' ))
                                ->select( DB::raw( 'hsi.id,hsi.detail,hsi.status_image_in_local,hsi.image_url_in_local' ))
                                ->where( DB::raw( 'sf.pageKey' ), 'home')
                                ->where( DB::raw( 'sfd.field' ), 'home_slide_main_img_address')
                                ->get();
            
            return view('admin/home_page/admin_edit_slide_1',$data);
        }else{
            return redirect()->route('admin_login');
        }
    }

    public function updateHomePageSlide1(Request $request)
    {
        $status = true;
        try {
            DB::transaction(function () use ($request) {
                $single_page_font = DB::table('single_page_font')
                                    ->select('id')
                                    ->where('pageKey', 'home')
                                    ->first();
                $single_page_font_detail =  DB::table('single_page_font as sf')
                                            ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                                            ->select( DB::raw( 'sfd.id' ))
                                            ->where( DB::raw( 'sf.pageKey' ), 'home')
                                            ->where( DB::raw( 'sfd.field' ), 'home_slide_main_img_address')
                                            ->first();
                $slideImg = DB::table('single_page_font as sf')
                                    ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                                    ->join('home_slide_img as hsi',  DB::raw( 'sfd.id' ), '=', DB::raw( 'hsi.single_page_font_detail_id' ))
                                    ->select( DB::raw( 'hsi.id,hsi.detail' ))
                                    ->where( DB::raw( 'sf.pageKey' ), 'home')
                                    ->where( DB::raw( 'sfd.field' ), 'home_slide_main_img_address')
                                    ->get();
                $status_image_in_local = $request->input('status_image_in_local');
                $image_url_in_local = $request->input('image_url_in_local');
                $image_id_old = $request->input('image_id_old');
                $detail = $request->file('detail');
                $displayInfor = $request->input('displayInfor');
                $single_page_font_id = "";
                $single_page_font_detail_id = "";
                $dataUpdate = [];
                if($single_page_font){
                    $single_page_font_id = $single_page_font->id;
                }else{
                    DB::table('single_page_font')->insert(['pageKey'=>'home']);
                    $single_page_font_id = DB::getPdo()->lastInsertId();
                }
                if($single_page_font_id){
                    if(!$single_page_font_detail){
                        DB::table('single_page_font_detail')->insert([
                            'field' => 'home_slide_main_img_address',
                            'detail' => "",
                            'single_page_font_id' => $single_page_font_id,
                            'display' => (int) $displayInfor
                        ]);
                        $single_page_font_detail_id = DB::getPdo()->lastInsertId();
                    }else{
                        DB::table('single_page_font_detail')->where('id',$single_page_font_detail->id)
                        ->update([
                            'display' => (int) $displayInfor
                        ]);
                        $single_page_font_detail_id = $single_page_font_detail->id;
                    }
                }
                DB::table('home_slide_img')->delete();
                if($single_page_font_detail_id){
                    for($i=0;$i<count($slideImg);$i++){
                        $checkHas = false;
                        for($j=0;$j<count($image_id_old);$j++){
                            if($slideImg[$i]->id==$image_id_old[$j]){
                                $checkHas = true;
                                break;
                            }
                        }
                        if(!$checkHas){
                            Storage::delete('upload',$slideImg[$i]->detail);
                        }
                    }
                    for($i=0;$i<count($status_image_in_local);$i++){
                        if($status_image_in_local[$i]){
                            array_push($dataUpdate,array(
                                'single_page_font_detail_id' => $single_page_font_detail_id,
                                'detail' => "",
                                'status_image_in_local' => $status_image_in_local[$i] ? 1 : 0,
                                'image_url_in_local' => $image_url_in_local[$i],
                            ));
                        }else{
                            if($image_id_old[$i]==""){
                                if(isset($detail[$i])){
                                    $path = Storage::putFile('upload', $detail[$i]);
                                    array_push($dataUpdate,array(
                                        'single_page_font_detail_id' => $single_page_font_detail_id,
                                        'detail' => $path,
                                        'status_image_in_local' => $status_image_in_local[$i] ? 1 : 0,
                                        'image_url_in_local' => "",
                                    ));
                                }
                            }else{
                                $path = "";
                                if(count($slideImg)){
                                    for($j=0;$j<count($slideImg);$j++){
                                        if($image_id_old[$i]==$slideImg[$j]->id){
                                            $path = $slideImg[$j]->detail;
                                            break;
                                        }
                                    }
                                }
                                if($path){
                                    array_push($dataUpdate,array(
                                        'single_page_font_detail_id' => $single_page_font_detail_id,
                                        'detail' => $path,
                                        'status_image_in_local' => $status_image_in_local[$i] ? 1 : 0,
                                        'image_url_in_local' => "",
                                    ));
                                }
                            }
                        }
                    }
                    DB::table('home_slide_img')->insert($dataUpdate);
                }
            });
        } catch (\Exception $e) {
            $status = false;
        }
        return redirect('/admin/home/slide1')->with('statusSave', $status ? 'success' : 'fail');
    }

    public function pageEditHomePageParaghap2()
    {
        $data["route"] = "pageEditHomePageParaghap2";
        $data["routeType"] = "sub";
        if (Auth::check()) {
            $data['iconBrowser'] = DB::table('single_page_font as sf')
                    ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                    ->select( DB::raw( 'sfd.field,sfd.detail' ))
                    ->where( DB::raw( 'sf.pageKey' ), 'home')
                    ->where( DB::raw( 'sfd.field' ), 'system_logo_ico_img_address')
                    ->first();
            $display = DB::table('single_page_font as sf')
                    ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                    ->select( DB::raw( 'sfd.display' ))
                    ->where( DB::raw( 'sf.pageKey' ), 'home')
                    ->where( DB::raw( 'sfd.field' ), 'home_paraghap_2_topic')
                    ->first();
            $data['display'] = is_null($display) ? 1 : (is_null($display->display) ? 1 : $display->display);    
            $infor = DB::table('single_page_font as sf')
                    ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                    ->select( DB::raw( 'sfd.field,sfd.detail' ))
                    ->where( DB::raw( 'sf.pageKey' ), 'home')
                    ->get();
            if(count($infor)){
                foreach($infor as $item){
                    $data[$item->field] = $item->detail;
                }
            }
            return view('admin/home_page/admin_edit_paraghap_2',$data);
        }else{
            return redirect()->route('admin_login');
        }
    }

    public function updateHomePageParaghap2(Request $request)
    {
        $status = true;
        try {
            DB::transaction(function () use ($request) {
                $data = DB::table('single_page_font')
                        ->select('id')
                        ->where('pageKey', 'home')
                        ->first();
                $id = null;
                if($data){
                    $id = $data->id;
                }else{
                    DB::table('single_page_font')->insert(['pageKey'=>'home']);
                    $id = DB::getPdo()->lastInsertId();
                }
                if($id){
                    $detail = DB::table('single_page_font_detail')
                            ->select('field','detail')
                            ->where('single_page_font_id', $id)
                            ->get();
                    $field = [];
                    if(count($detail)){
                        foreach($detail as $item){
                            $field[$item->field] = $item->detail;
                        }
                    }
                    $dataUpdate = [];
                    DB::table('single_page_font_detail')->where('single_page_font_id', $id)->where('field', 'home_paraghap_2_topic')->orWhere('field', 'home_paraghap_2_detail')->delete();
                    $displayInfor = $request->input('displayInfor');
                    array_push($dataUpdate,array(
                        'field' => 'home_paraghap_2_topic',
                        'detail' => $request->input('home_paraghap_2_topic'),
                        'single_page_font_id' => $id,
                        'display' => (int) $displayInfor
                    ));
                    array_push($dataUpdate,array(
                        'field' => 'home_paraghap_2_detail',
                        'detail' => htmlentities($request->input('home_paraghap_2_detail')),
                        'single_page_font_id' => $id,
                        'display' => (int) $displayInfor
                    ));
                    if($request->file('home_paraghap_2_img_address')){
                        if(isset($field["home_paraghap_2_img_address"])){
                            if($field["home_paraghap_2_img_address"]){
                                Storage::delete('upload',$field["home_paraghap_2_img_address"]);
                            }
                        }
                        DB::table('single_page_font_detail')->where('single_page_font_id', $id)->where('field', 'home_paraghap_2_img_address')->delete();
                        $path = Storage::putFile('upload', $request->file('home_paraghap_2_img_address'));
                        array_push($dataUpdate,array(
                            'field' => 'home_paraghap_2_img_address',
                            'detail' => $path,
                            'single_page_font_id' => $id,
                            'display' => (int) $displayInfor
                        ));
                    }
                }
                DB::table('single_page_font_detail')->insert($dataUpdate);
            });
        } catch (\Exception $e) {
            $status = false;
        }
        return redirect('/admin/home/paraghap2')->with('statusSave', $status ? 'success' : 'fail');
    }

    public function pageEditHomePageParaghap3()
    {
        $data["route"] = "pageEditHomePageParaghap3";
        $data["routeType"] = "sub";
        if (Auth::check()) {
            $data['iconBrowser'] = DB::table('single_page_font as sf')
                    ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                    ->select( DB::raw( 'sfd.field,sfd.detail' ))
                    ->where( DB::raw( 'sf.pageKey' ), 'home')
                    ->where( DB::raw( 'sfd.field' ), 'system_logo_ico_img_address')
                    ->first();
            $display = DB::table('single_page_font as sf')
                    ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                    ->select( DB::raw( 'sfd.display' ))
                    ->where( DB::raw( 'sf.pageKey' ), 'home')
                    ->where( DB::raw( 'sfd.field' ), 'home_paraghap_3_topic')
                    ->first();
            $data['display'] = is_null($display) ? 1 : (is_null($display->display) ? 1 : $display->display);
            $infor = DB::table('single_page_font as sf')
                    ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                    ->select( DB::raw( 'sfd.field,sfd.detail' ))
                    ->where( DB::raw( 'sf.pageKey' ), 'home')
                    ->get();
            if(count($infor)){
                foreach($infor as $item){
                    $data[$item->field] = $item->detail;
                }
            }
            return view('admin/home_page/admin_edit_paraghap_3',$data);
        }else{
            return redirect()->route('admin_login');
        }
    }

    public function updateHomePageParaghap3(Request $request)
    {
        $status = true;
        try {
            DB::transaction(function () use ($request) {
                $data = DB::table('single_page_font')
                        ->select('id')
                        ->where('pageKey', 'home')
                        ->first();
                $id = null;
                if($data){
                    $id = $data->id;
                }else{
                    DB::table('single_page_font')->insert(['pageKey'=>'home']);
                    $id = DB::getPdo()->lastInsertId();
                }
                if($id){
                    $detail = DB::table('single_page_font_detail')
                            ->select('field','detail')
                            ->where('single_page_font_id', $id)
                            ->get();
                    $field = [];
                    if(count($detail)){
                        foreach($detail as $item){
                            $field[$item->field] = $item->detail;
                        }
                    }
                    $dataUpdate = [];
                    $displayInfor = $request->input('displayInfor');
                    DB::table('single_page_font_detail')
                    ->where('single_page_font_id', $id)
                    ->where('field', 'home_paraghap_3_topic')
                    ->orWhere('field', 'home_paraghap_3_card1_topic')
                    ->orWhere('field', 'home_paraghap_3_card2_topic')
                    ->orWhere('field', 'home_paraghap_3_card3_topic')
                    ->orWhere('field', 'home_paraghap_3_card4_topic')
                    ->delete();
                    array_push($dataUpdate,array(
                        'field' => 'home_paraghap_3_topic',
                        'detail' => $request->input('home_paraghap_3_topic'),
                        'single_page_font_id' => $id,
                        'display' => (int) $displayInfor
                    ));
                    array_push($dataUpdate,array(
                        'field' => 'home_paraghap_3_card1_topic',
                        'detail' => $request->input('home_paraghap_3_card1_topic'),
                        'single_page_font_id' => $id,
                        'display' => (int) $displayInfor
                    ));
                    array_push($dataUpdate,array(
                        'field' => 'home_paraghap_3_card2_topic',
                        'detail' => $request->input('home_paraghap_3_card2_topic'),
                        'single_page_font_id' => $id,
                        'display' => (int) $displayInfor
                    ));
                    array_push($dataUpdate,array(
                        'field' => 'home_paraghap_3_card3_topic',
                        'detail' => $request->input('home_paraghap_3_card3_topic'),
                        'single_page_font_id' => $id,
                        'display' => (int) $displayInfor
                    ));
                    array_push($dataUpdate,array(
                        'field' => 'home_paraghap_3_card4_topic',
                        'detail' => $request->input('home_paraghap_3_card4_topic'),
                        'single_page_font_id' => $id,
                        'display' => (int) $displayInfor
                    ));
                    if($request->file('home_paraghap_3_card1_img_address')){
                        if(isset($field["home_paraghap_3_card1_img_address"])){
                            if($field["home_paraghap_3_card1_img_address"]){
                                Storage::delete('upload',$field["home_paraghap_3_card1_img_address"]);
                            }
                        }
                        DB::table('single_page_font_detail')->where('single_page_font_id', $id)->where('field', 'home_paraghap_3_card1_img_address')->delete();
                        $path = Storage::putFile('upload', $request->file('home_paraghap_3_card1_img_address'));
                        array_push($dataUpdate,array(
                            'field' => 'home_paraghap_3_card1_img_address',
                            'detail' => $path,
                            'single_page_font_id' => $id,
                            'display' => (int) $displayInfor
                        ));
                    }
                    if($request->file('home_paraghap_3_card2_img_address')){
                        if(isset($field["home_paraghap_3_card2_img_address"])){
                            if($field["home_paraghap_3_card2_img_address"]){
                                Storage::delete('upload',$field["home_paraghap_3_card2_img_address"]);
                            }
                        }
                        DB::table('single_page_font_detail')->where('single_page_font_id', $id)->where('field', 'home_paraghap_3_card2_img_address')->delete();
                        $path = Storage::putFile('upload', $request->file('home_paraghap_3_card2_img_address'));
                        array_push($dataUpdate,array(
                            'field' => 'home_paraghap_3_card2_img_address',
                            'detail' => $path,
                            'single_page_font_id' => $id,
                            'display' => (int) $displayInfor
                        ));
                    }
                    if($request->file('home_paraghap_3_card3_img_address')){
                        if(isset($field["home_paraghap_3_card3_img_address"])){
                            if($field["home_paraghap_3_card3_img_address"]){
                                Storage::delete('upload',$field["home_paraghap_3_card3_img_address"]);
                            }
                        }
                        DB::table('single_page_font_detail')->where('single_page_font_id', $id)->where('field', 'home_paraghap_3_card3_img_address')->delete();
                        $path = Storage::putFile('upload', $request->file('home_paraghap_3_card3_img_address'));
                        array_push($dataUpdate,array(
                            'field' => 'home_paraghap_3_card3_img_address',
                            'detail' => $path,
                            'single_page_font_id' => $id,
                            'display' => (int) $displayInfor
                        ));
                    }
                    if($request->file('home_paraghap_3_card4_img_address')){
                        if(isset($field["home_paraghap_3_card4_img_address"])){
                            if($field["home_paraghap_3_card4_img_address"]){
                                Storage::delete('upload',$field["home_paraghap_3_card4_img_address"]);
                            }
                        }
                        DB::table('single_page_font_detail')->where('single_page_font_id', $id)->where('field', 'home_paraghap_3_card4_img_address')->delete();
                        $path = Storage::putFile('upload', $request->file('home_paraghap_3_card4_img_address'));
                        array_push($dataUpdate,array(
                            'field' => 'home_paraghap_3_card4_img_address',
                            'detail' => $path,
                            'single_page_font_id' => $id,
                            'display' => (int) $displayInfor
                        ));
                    }
                }
                DB::table('single_page_font_detail')->insert($dataUpdate);
            });
        } catch (\Exception $e) {
            $status = false;
        }
        return redirect('/admin/home/paraghap3')->with('statusSave', $status ? 'success' : 'fail');
    }
}
