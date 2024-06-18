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
            'pic.*' => 'nullable|string|max:255', // Validate array of inputs
            'department.*' => 'nullable|string|max:255', // Validate array of inputs
            'purpose.*' => 'nullable|string', // Validate array of inputs
        ]);
    
        $inputBy = Auth::user();
    
        // Cari tamu berdasarkan NIK
        $guest = Guest::where('nik', $request->nik)->first();
    
        // Jika tamu sudah ada, update data
        if ($guest) {
            $guest->update([
                'full_name' => $request->full_name,
                'address' => $request->address,
                'institution' => $request->institution,
                'phone_number' => $request->phone_number,
                'number_of_people' => $request->number_of_people,
                'inputBy' => $inputBy->name,
                'janji_temu' => $request->janji_temu
            ]);
    
            // Sync the purposes for the guest
            $purposes = [];
            foreach ($request->pic as $index => $pic) {
                $purposes[] = [
                    'pic' => $pic,
                    'department' => $request->department[$index],
                    'purpose' => $request->purpose[$index]
                ];
            }
            $guest->purposes()->delete(); // Remove existing purposes
            $guest->purposes()->createMany($purposes); // Create new purposes
    
            return redirect()->back()->with('success', 'Data tamu berhasil diperbarui.');
        }
    
        // Jika tamu belum ada, buat data baru
        $guest = Guest::create([
            'nik' => $request->nik,
            'full_name' => $request->full_name,
            'address' => $request->address,
            'institution' => $request->institution,
            'phone_number' => $request->phone_number,
            'number_of_people' => $request->number_of_people,
            'check_in_time' => Carbon::now('Asia/Jakarta'),
            'inputBy' => $inputBy->name,
            'janji_temu' => $request->janji_temu
        ]);
    
        // Create purposes for the guest
        $purposes = [];
        foreach ($request->pic as $index => $pic) {
            $purposes[] = [
                'pic' => $pic,
                'department' => $request->department[$index],
                'purpose' => $request->purpose[$index]
            ];
        }
        $guest->purposes()->createMany($purposes);
    
        return redirect()->back()->with('success', 'Data tamu berhasil disimpan.');
    }
    
    public function guestData(){
        $data = DB::table('guests')
        // ->join('purposes', 'guests.id', '=', 'purposes.guest_id')
        // ->select('guests.*','purposes.*')
        ->get();

        // $data = DB::table('guests')
        // ->join('purposes', 'guests.id', '=', 'purposes.guest_id')
        // ->select('guests.*')
        // ->groupBy('guests.id')
        // ->get();
    
        //dd($data);
        $tgl = Carbon::now('Asia/Jakarta')->format('l, d F Y H:i');
        return view('security.guest-list',compact('data', 'tgl'));
    }

    public function guestDetail(Request $request) {
            $userId = $request->input('user_id'); // Mengambil ID user dari parameter request
            $guest = Guest::find($userId); // Mencari guest berdasarkan ID
        
            // Pastikan guest ditemukan
            if (!$guest) {
                return response()->json(['error' => 'Guest not found'], 404);
            }
        
            // Mengembalikan data guest sebagai response JSON
            return response()->json([
                'full_name' => $guest->full_name ?? '-',
                'check_in_time' => $guest->check_in_time ?? '-',
                'check_out_time' => $guest->check_out_time ?? '-',
                'address' => $guest->address ?? '-',
                'institution' => $guest->institution ?? '-',
                'number_of_people' => $guest->number_of_people ?? '-',
                'phone_number' => $guest->phone_number ?? '-',
                'nik' => $guest->nik ?? '-',
                'purposes' => $guest->purposes->map(function($purpose) {
                    return [
                        'purpose' => $purpose->purpose ?? '-',
                        'pic' => $purpose->pic ?? '-',
                        'department' => $purpose->department ?? '-',
                        'janji_temu' => $purpose->janji_temu ?? '-',
                    ];
                }),
                'status' => $guest->status ?? '-',
                'inputBy' => $guest->inputBy ?? '-',
                'validator' => $guest->validator ?? '-',
                'janji_temu' => $guest->janji_temu ?? '-',
            ]);
    }
    
}
