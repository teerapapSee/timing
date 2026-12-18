<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
class AdminEditTempleController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
       
    }

    public function pageEditTempleCoverPage()
    {
        $data["route"] = "pageEditTempleCoverPage";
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
                        ->where( DB::raw( 'sf.pageKey' ), 'temple')
                        ->get();
            if(count($infor)){
                foreach($infor as $item){
                    $data[$item->field] = $item->detail;
                }
            }
            return view('admin/temple_page/admin_edit_cover',$data);
        }else{
            return redirect()->route('admin_login');
        }
    }

    public function updateTempleCoverPage(Request $request)
    {
        $status = true;
        try {
            DB::transaction(function () use ($request) {
                $dataUpdate = [];
                $data = DB::table('single_page_font')
                        ->select('id')
                        ->where('pageKey', 'temple')
                        ->first();
                $id = null;
                if($data){
                    $id = $data->id;
                }else{
                    DB::table('single_page_font')->insert(['pageKey'=>'temple']);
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
                    if($request->file('temple_cover_img_address')){
                        if(isset($field["temple_cover_img_address"])){
                            if($field["temple_cover_img_address"]){
                                Storage::delete('upload',$field["temple_cover_img_address"]);
                            }
                        }
                        DB::table('single_page_font_detail')->where('single_page_font_id', $id)->where('field', 'temple_cover_img_address')->delete();
                        $path = Storage::putFile('upload', $request->file('temple_cover_img_address'));
                        array_push($dataUpdate,array(
                            'field' => 'temple_cover_img_address',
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
        return redirect('/admin/temple/cover')->with('statusSave', $status ? 'success' : 'fail');
    }


    public function pageEditTempleParaghap1Page()
    {
        $data["route"] = "pageEditTempleParaghap1Page";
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
                    ->where( DB::raw( 'sf.pageKey' ), 'temple')
                    ->where( DB::raw( 'sfd.field' ), 'temple_paraghap1')
                    ->first();
            $data['display'] = is_null($display) ? 1 : (is_null($display->display) ? 1 : $display->display);
            $infor = DB::table('single_page_font as sf')
                        ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                        ->select( DB::raw( 'sfd.field,sfd.detail' ))
                        ->where( DB::raw( 'sf.pageKey' ), 'temple')
                        ->get();
            if(count($infor)){
                foreach($infor as $item){
                    $data[$item->field] = ($item->field == "temple_paraghap1") ? 1 : $item->detail;
                }
            }
            if(isset($data["temple_paraghap1"])){
                $data["paragraph"]  = DB::table('temple_paraghap1')
                                      ->get();
            }else{
                $data["paragraph"] = [];
            }
            return view('admin/temple_page/admin_edit_paragraph_1',$data);
        }else{
            return redirect()->route('admin_login');
        }
    }
    

    public function updateTempleParaghap1Page(Request $request)
    {
        $status = true;
        try {
            DB::transaction(function () use ($request) {
               
                $data = DB::table('single_page_font')
                        ->select('id')
                        ->where('pageKey', 'temple')
                        ->first();
                $id = null;
                if($data){
                    $id = $data->id;
                }else{
                    DB::table('single_page_font')->insert(['pageKey'=>'temple']);
                    $id = DB::getPdo()->lastInsertId();
                }
                if($id){
                    $detail = DB::table('single_page_font_detail')
                            ->select('field','id')
                            ->where('single_page_font_id', $id)
                            ->get();
                    $fieldID = [];
                    if(count($detail)){
                        foreach($detail as $item){
                            $fieldID[$item->field] = $item->id;
                        }
                    }
                    $displayInfor = $request->input('displayInfor');
                    
                    if(!isset($fieldID["temple_paraghap1"])){
                        DB::table('single_page_font_detail')->insert(array(
                            'field' => 'temple_paraghap1',
                            'detail' => NULL,
                            'single_page_font_id' => $id,
                            'display' => (int) $displayInfor
                        ));
                        $fieldID["temple_paraghap1"] = DB::getPdo()->lastInsertId();
                    }else{
                        DB::table('single_page_font_detail')->where('id',$fieldID["temple_paraghap1"])
                        ->update([
                            'display' => (int) $displayInfor
                        ]);
                    }
                    $dataImage = DB::table('temple_paraghap1')
                                ->select('id','status_image_in_local','image_detail')
                                ->get();
                    DB::table('temple_paraghap1')->delete();
                    $dataUpdate_temple_paraghap1 = [];
                    $temple_id = $request->input('id');
                    $temple_paraghap1_topic = $request->input('temple_paraghap1_topic');
                    $temple_paraghap1_detail = $request->input('temple_paraghap1_detail');
                    $temple_paraghap1_img_address = $request->file('temple_paraghap1_img_address');
                    for($i = 0;$i<count($temple_paraghap1_detail);$i++){
                        $oldStatusLocal = 1;
                        $oldPath = NULL;
                        $path = isset($temple_paraghap1_img_address[$i]) ? Storage::putFile('upload', $temple_paraghap1_img_address[$i]) : NULL;
                        if($temple_id[$i]!=""){
                            if(count($dataImage)){
                                for($j = 0;$j<count($dataImage);$j++){
                                    if($temple_id[$i] == $dataImage[$j]->id){
                                        if(isset($temple_paraghap1_img_address[$i])){
                                            if(!$dataImage[$j]->status_image_in_local){
                                                Storage::delete('upload',$dataImage[$j]->image_detail);
                                            }
                                        }
                                        $oldStatusLocal = $dataImage[$j]->status_image_in_local;
                                        $oldPath = $dataImage[$j]->status_image_in_local == 0 ? $dataImage[$j]->image_detail : NULL;
                                    }
                                }
                            }
                        }
                        array_push($dataUpdate_temple_paraghap1,array(
                            'single_page_font_detail_id' => $fieldID["temple_paraghap1"],
                            'topic' => $temple_paraghap1_topic[$i],
                            'text_detail' => htmlentities($temple_paraghap1_detail[$i]),
                            'image_detail' => $path ? $path : $oldPath,
                            'status_image_in_local' => $path ? 0 : $oldStatusLocal,
                            'image_url_in_local' => $path ? NULL : ($oldStatusLocal ? asset('images/slide1.jpg') : NULL),
                        ));
                    }
                    DB::table('temple_paraghap1')->insert($dataUpdate_temple_paraghap1);
                }
            });
        } catch (\Exception $e) {
            $status = false;
        }
        return redirect('/admin/temple/paraghap1')->with('statusSave', $status ? 'success' : 'fail');

        
    }

    public function pageEditTempleParaghap2Page()
    {
        $data["route"] = "pageEditTempleParaghap2Page";
        $data["routeType"] = "sub";
        if (Auth::check()) {
            $data['iconBrowser'] = DB::table('single_page_font as sf')
                    ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                    ->select( DB::raw( 'sfd.field,sfd.detail' ))
                    ->where( DB::raw( 'sf.pageKey' ), 'home')
                    ->where( DB::raw( 'sfd.field' ), 'system_logo_ico_img_address')
                    ->first();
            $temple_timeline_topic = DB::table('single_page_font as sf')
                                            ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                                            ->select( DB::raw( 'sfd.detail' ))
                                            ->where( DB::raw( 'sf.pageKey' ), 'temple')
                                            ->where( DB::raw( 'sfd.field' ), 'temple_timeline_topic')
                                            ->first();
            $data['temple_timeline_topic'] = $temple_timeline_topic != null ? $temple_timeline_topic->detail : '';
            $display = DB::table('single_page_font as sf')
                        ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                        ->select( DB::raw( 'sfd.display' ))
                        ->where( DB::raw( 'sf.pageKey' ), 'temple')
                        ->where( DB::raw( 'sfd.field' ), 'temple_timeline_topic')
                        ->first();
            $data['display'] = is_null($display) ? 1 : (is_null($display->display) ? 1 : $display->display);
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
            return view('admin/temple_page/admin_edit_paragraph_2',$data);
        }else{
            return redirect()->route('admin_login');
        }
    }

    public function updateTempleParaghap2Page(Request $request)
    {
        $status = true;
        try {
            DB::transaction(function () use ($request) {
                $data = DB::table('single_page_font')
                        ->select('id')
                        ->where('pageKey', 'temple')
                        ->first();
                $id = null;
                if($data){
                    $id = $data->id;
                }else{
                    DB::table('single_page_font')->insert(['pageKey'=>'temple']);
                    $id = DB::getPdo()->lastInsertId();
                }
                if($id){
                    $detail = DB::table('single_page_font_detail')
                            ->select('field','id')
                            ->where('single_page_font_id', $id)
                            ->get();
                    $fieldID = [];
                    if(count($detail)){
                        foreach($detail as $item){
                            $fieldID[$item->field] = $item->id;
                        }
                    }
                    $displayInfor = $request->input('displayInfor');
                    if(!isset($fieldID["temple_timeline"])){
                        DB::table('single_page_font_detail')->insert(array(
                            'field' => 'temple_timeline',
                            'detail' => NULL,
                            'single_page_font_id' => $id,
                            'display' => (int) $displayInfor
                        ));
                        $fieldID["temple_timeline"] = DB::getPdo()->lastInsertId();
                    }else{
                        DB::table('single_page_font_detail')
                        ->where('id' , $fieldID["temple_timeline"])
                        ->update(array(
                            'display' => (int) $displayInfor
                        ));
                    }
                    if(!isset($fieldID["temple_timeline_topic"])){
                        DB::table('single_page_font_detail')->insert(array(
                            'field' => 'temple_timeline_topic',
                            'detail' => $request->input('temple_paraghap2_main_topic'),
                            'single_page_font_id' => $id,
                            'display' => (int) $displayInfor
                        ));
                    }else{
                        DB::table('single_page_font_detail')
                        ->where('single_page_font_id', $id)
                        ->where('field', 'temple_timeline_topic')
                        ->update(array(
                            'detail' => $request->input('temple_paraghap2_main_topic'),
                            'display' => (int) $displayInfor
                        ));
                    }
                    $dataUpdate_temple_paraghap2_img = [];
                    $temple_paraghap2_topic = $request->input('temple_paraghap2_topic');
                    $temple_paraghap2_dateText = $request->input('temple_paraghap2_dateText');
                    $timelineImg = $request->file('timelineImg');
                    $timelineImgOld = $request->input('timelineImgOld') != null ? $request->input('timelineImgOld') : [];
                    $timelineOldData = DB::table('temple_timeline')->select("id")->get();
                    $timelineOldDataID = [];
                    for($i=0;$i<count($timelineOldData);$i++){
                        array_push($timelineOldDataID,$timelineOldData[$i]->id);
                    }
                    for($i = 0;$i<count($temple_paraghap2_topic);$i++){
                        $dataInsert["single_page_font_detail_id"] = $fieldID["temple_timeline"];
                        $dataInsert["topic"] = $temple_paraghap2_topic[$i];
                        $dataInsert["dateText"] = $temple_paraghap2_dateText[$i];
                        DB::table('temple_timeline')->insert($dataInsert);
                        $new_temple_timeline_id = DB::getPdo()->lastInsertId();
                           
                        if(isset($timelineImg[$i])){
                            for($j = 0;$j<count($timelineImg[$i]);$j++){
                                $path = isset($timelineImg[$i][$j]) ? Storage::putFile('upload', $timelineImg[$i][$j]) : NULL;
                                array_push($dataUpdate_temple_paraghap2_img,array(
                                "temple_timeline_id" => $new_temple_timeline_id,
                                "detail" => $path
                                ));
                            }
                        }
                        if(isset($timelineImgOld[$i])){
                            for($j = 0;$j<count($timelineImgOld[$i]);$j++){
                                array_push($dataUpdate_temple_paraghap2_img,array(
                                "temple_timeline_id" => $new_temple_timeline_id,
                                "detail" => $timelineImgOld[$i][$j]
                                ));
                            }
                        }
                        
                    }
                    $dataImage = DB::table('temple_timeline_img')->get();
                    for($i = 0;$i<count($dataImage);$i++){
                        $ckDeleteFile = true;
                        
                        for($j = 0;$j<count($dataUpdate_temple_paraghap2_img);$j++){
                            if($dataImage[$i]->detail == $dataUpdate_temple_paraghap2_img[$j]["detail"]){
                                $ckDeleteFile = false;
                                break;
                            }
                        }
                        
                        if($ckDeleteFile){
                           Storage::delete('upload',$dataImage[$i]->detail);
                        }
                    }
                    DB::table('temple_timeline')->whereIn("id",$timelineOldDataID)->delete();
                    DB::table('temple_timeline_img')->whereIn("temple_timeline_id",$timelineOldDataID)->delete();
                    DB::table('temple_timeline_img')->insert($dataUpdate_temple_paraghap2_img);
                    
                }

            });
        } catch (\Exception $e) {
            $status = false;
        }
        return redirect('/admin/temple/paraghap2')->with('statusSave', $status ? 'success' : 'fail');
    
    }

    public function pageEditTempleParaghap3Page()
    {
        $data["route"] = "pageEditTempleParaghap3Page";
        $data["routeType"] = "sub";
        if (Auth::check()) {
            $data['iconBrowser'] = DB::table('single_page_font as sf')
                    ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                    ->select( DB::raw( 'sfd.field,sfd.detail' ))
                    ->where( DB::raw( 'sf.pageKey' ), 'home')
                    ->where( DB::raw( 'sfd.field' ), 'system_logo_ico_img_address')
                    ->first();
            $temple_build_update_topic = DB::table('single_page_font as sf')
                                            ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                                            ->select( DB::raw( 'sfd.detail' ))
                                            ->where( DB::raw( 'sf.pageKey' ), 'temple')
                                            ->where( DB::raw( 'sfd.field' ), 'temple_build_update_topic')
                                            ->first();
            $data['temple_build_update_topic'] = $temple_build_update_topic != null ? $temple_build_update_topic->detail : '';
            $display = DB::table('single_page_font as sf')
                        ->join('single_page_font_detail as sfd',  DB::raw( 'sf.id' ), '=', DB::raw( 'sfd.single_page_font_id' ))
                        ->select( DB::raw( 'sfd.display' ))
                        ->where( DB::raw( 'sf.pageKey' ), 'temple')
                        ->where( DB::raw( 'sfd.field' ), 'temple_build_update_topic')
                        ->first();
            $data['display'] = is_null($display) ? 1 : (is_null($display->display) ? 1 : $display->display);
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
            return view('admin/temple_page/admin_edit_paragraph_3',$data);
        }else{
            return redirect()->route('admin_login');
        }
    }

    public function updateTempleParaghap3Page(Request $request)
    {
        $status = true;
        try {
            DB::transaction(function () use ($request) {
                $data = DB::table('single_page_font')
                        ->select('id')
                        ->where('pageKey', 'temple')
                        ->first();
                $id = null;
                if($data){
                    $id = $data->id;
                }else{
                    DB::table('single_page_font')->insert(['pageKey'=>'temple']);
                    $id = DB::getPdo()->lastInsertId();
                }
                if($id){
                    $detail = DB::table('single_page_font_detail')
                            ->select('field','id')
                            ->where('single_page_font_id', $id)
                            ->get();
                    $fieldID = [];
                    if(count($detail)){
                        foreach($detail as $item){
                            $fieldID[$item->field] = $item->id;
                        }
                    }
                    $displayInfor = $request->input('displayInfor');
                    if(!isset($fieldID["temple_build_update"])){
                        DB::table('single_page_font_detail')->insert(array(
                            'field' => 'temple_build_update',
                            'detail' => NULL,
                            'single_page_font_id' => $id,
                            'display' => (int) $displayInfor
                        ));
                        $fieldID["temple_build_update"] = DB::getPdo()->lastInsertId();
                    }else{
                        DB::table('single_page_font_detail')
                        ->where('id',$fieldID["temple_build_update"])
                        ->update(array(
                            'display' => (int) $displayInfor
                        ));
                    }
                    if(!isset($fieldID["temple_build_update_topic"])){
                        DB::table('single_page_font_detail')->insert(array(
                            'field' => 'temple_build_update_topic',
                            'detail' => $request->input('temple_paraghap3_main_topic'),
                            'single_page_font_id' => $id,
                            'display' => (int) $displayInfor
                        ));
                    }else{
                        DB::table('single_page_font_detail')
                        ->where('single_page_font_id', $id)
                        ->where('field', 'temple_build_update_topic')
                        ->update(array(
                            'detail' => $request->input('temple_paraghap3_main_topic'),
                            'display' => (int) $displayInfor
                        ));
                    }
                    $dataUpdate_temple_paraghap3_img = [];
                    $temple_paraghap3_topic = is_null($request->input('temple_paraghap3_topic')) ? [] : $request->input('temple_paraghap3_topic');
                    $temple_paraghap3_detail = $request->input('temple_paraghap3_detail');
                    $buildImg = $request->file('buildImg');
                   
                    for($i = 0;$i<count($temple_paraghap3_topic);$i++){
                        $dataInsert["single_page_font_detail_id"] = $fieldID["temple_build_update"];
                        $dataInsert["topic"] = $temple_paraghap3_topic[$i];
                        $dataInsert["detail"] = $temple_paraghap3_detail[$i];
                        DB::table('temple_build_update')->insert($dataInsert);
                        $new_timing_build_update_id = DB::getPdo()->lastInsertId();
                           
                        if(isset($buildImg[$i])){
                            for($j = 0;$j<count($buildImg[$i]);$j++){
                                $path = isset($buildImg[$i][$j]) ? Storage::putFile('upload', $buildImg[$i][$j]) : NULL;
                                array_push($dataUpdate_temple_paraghap3_img,array(
                                "timing_build_update_id" => $new_timing_build_update_id,
                                "detail" => $path
                                ));
                            }
                        }
                    }
                    DB::table('temple_build_update_img')->insert($dataUpdate_temple_paraghap3_img);
                    
                }

            });
        } catch (\Exception $e) {
            $status = false;
        }
        return redirect('/admin/temple/paraghap3')->with('statusSave', $status ? 'success' : 'fail');
    
    }

    public function deleteTempleParaghap3Page(Request $request)
    {
        $status = true;
        try {
            DB::transaction(function () use ($request) {
                $oldData = DB::table('temple_build_update_img')->select("detail")->where("timing_build_update_id",$request->input('id'))->get();
                for($i = 0;$i<count($oldData);$i++){
                    Storage::delete('upload',$oldData[$i]->detail);
                }
                DB::table('temple_build_update_img')->where("timing_build_update_id",$request->input('id'))->delete();
                DB::table('temple_build_update')->where("id",$request->input('id'))->delete();

            });
        } catch (\Exception $e) {
            $status = false;
        }
        return redirect('/admin/temple/paraghap3')->with('statusSave', $status ? 'success' : 'fail');

    }

  
}
