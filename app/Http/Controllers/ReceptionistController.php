<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

use App\Models\User;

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

    public function register(){

        $data = DB::table('users')->get();
        // dd($data);
        $tgl = Carbon::now('Asia/Jakarta')->format('l, d F Y H:i');

        return view('security.register',compact('data', 'tgl'));
    }


    public function registerStore(Request $request){


        // Validasi data yang diterima
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required',
            'role' => 'required'
        ]);

        //dd($validator);

        // Jika validasi gagal
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        //dd($validator->fails());
        // Simpan data ke database
        $data = DB::table('users')->insert([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        //dd($request->all());


       
        return redirect()->back()->with('success', 'Register account berhasil!.')->with('data', $data);
    }

    public function show(Request $request)
    {
        
        $userId = $request->input('user_id'); // Mengambil ID user dari parameter request
        $user = User::find($userId); // Mencari user berdasarkan ID

        // Pastikan user ditemukan
        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        // Mengembalikan data user sebagai response JSON
        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'role' => $user->role,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $userId = $request->input('user_id');
        $newPassword = $request->input('password');

        $user = User::find($userId);
        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }
        
        $user->password = bcrypt($newPassword);
        $user->save();

        return response()->json(['success' => true]);
    }

        public function destroy($id)
        {
            $user = User::findOrFail($id);

            // Lakukan operasi delete
            $user->delete();

            return response()->json(['message' => 'User deleted successfully']);
        }
       
}
