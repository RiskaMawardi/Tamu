<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class ReceptionistController extends Controller
{
    // public function index(){
    //     $tgl = Carbon::now('Asia/Jakarta')->format('l, d F Y H:i');
    //     return view('receptionist.dashboard',['tgl' => $tgl]);
    // }


    public function validasi(Request $request){
        $id = $request->id;

        DB::table('guests')->where('id',$id)->update(['status'=> '1' , 'validator' => Auth::user()->name]);

        return redirect()->back()->with('success', 'Data tamu berhasil disimpan.');
    }

    public function checkout(Request $request){

        $id = $request->id;

        DB::table('guests')->where('id',$id)->update(['status'=> '2' ,'check_out_time' => Carbon::now('Asia/Jakarta') ,'validator' => Auth::user()->name]);

        return redirect()->back()->with('success', 'Data tamu berhasil disimpan.');

    }
    
       
}
