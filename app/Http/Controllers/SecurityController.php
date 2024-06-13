<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guest;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SecurityController extends Controller
{
    public function index(){
        $jmlTamu = Guest::whereDate('check_in_time',Carbon::today()->toDateString())->count();
        $instansiNames = Guest::whereDate('check_in_time', Carbon::today()->toDateString())
                        ->select('institution', DB::raw('COUNT(*) as count'))
                        ->groupBy('institution')
                        ->get();

        //dd($instansiNames); 
        $tgl = Carbon::now('Asia/Jakarta')->format('l, d F Y H:i');
        
        return view('security.dash',compact('jmlTamu', 'tgl','instansiNames'));

    }


    public function guestBook(){
        $tgl = Carbon::now('Asia/Jakarta')->format('l, d F Y H:i');
        return view('security.guest-book',['tgl' => $tgl]);
    }

    public function store(Request $request)
    {
        // Validasi input data
        $request->validate([
            'nik' => 'required|string|max:20',
            'full_name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'institution' => 'nullable|string|max:255',
            'phone_number' => 'required|string|max:15',
            'number_of_people' => 'nullable|integer',
            'pic' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'purpose' => 'nullable|string',
        ]);

        $inputBy = Auth::user();
       
        // Simpan data tamu ke dalam database
        
            $data = Guest::create([
                'nik' => $request->nik,
                'full_name' => $request->full_name,
                'address' => $request->address,
                'institution' => $request->institution,
                'phone_number' => $request->phone_number,
                'number_of_people' => $request->number_of_people,
                'pic' => $request->pic,
                'department' => $request->department,
                'purpose' => $request->purpose,
                'check_in_time' => Carbon::now('Asia/Jakarta'),
                'inputBy' => $inputBy->name,
                'janji_temu' => $request->janji_temu
            ]);

            

            return redirect()->back()->with('success', 'Data tamu berhasil disimpan.');
       
            // return redirect()->back()->with('error', 'Gagal menyimpan data tamu. Silakan coba lagi.');
        
    }

    public function guestData(){
        $data = Guest::all();
        $tgl = Carbon::now('Asia/Jakarta')->format('l, d F Y H:i');
        return view('security.guest-list',compact('data', 'tgl'));
    }
}
