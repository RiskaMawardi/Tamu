<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guest;
use App\Models\Department;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SecurityController extends Controller
{
    public function index(){
        $jmlTamu = Guest::whereDate('check_in_time',Carbon::today()->toDateString())->count();
       
        $tgl = Carbon::now('Asia/Jakarta')->format('l, d F Y H:i');

        $currentMonth = Carbon::now()->month;
        $lastMonth = Carbon::now()->subMonth()->month;

        $guestCountsByDepartment = DB::table('guests')
        ->leftJoin('purposes', 'guests.id', '=', 'purposes.guest_id')
        ->leftJoin('departments', 'purposes.department_id', '=', 'departments.id')
        ->select('departments.id as department_id', 'departments.department', DB::raw('count(guests.id) as guest_count'))
        ->whereMonth('guests.check_in_time', $currentMonth)
        ->groupBy('departments.id', 'departments.department')
        ->get();
    
        //dd($guestCountsByDepartment);
    

        // $guestsThisMonth = DB::table('guests')
        //         ->leftJoin('purposes', 'guests.id', '=', 'purposes.guest_id')
        //         ->leftJoin('departments', 'purposes.department_id', '=', 'departments.id')
        //         ->whereMonth('guests.check_in_time', $currentMonth)
        //         ->select('guests.institution', 'departments.department')
        //         ->distinct()
        //         ->get();

        $guestsLastMonth = DB::table('guests')
        ->leftJoin('purposes', 'guests.id', '=', 'purposes.guest_id')
        ->leftJoin('departments', 'purposes.department_id', '=', 'departments.id')
        ->select('departments.id as department_id', 'departments.department', DB::raw('count(guests.id) as guest_count'))
        ->whereMonth('guests.check_in_time', $lastMonth)
        ->groupBy('departments.id', 'departments.department')
        ->get();


        return view('security.dash',compact('jmlTamu', 'tgl', 'guestsLastMonth','guestCountsByDepartment'));

    }


    public function getGuestsByDepartment($departmentId)
{
    $currentMonth = Carbon::now()->month;
    $guests = DB::table('guests')
        ->leftJoin('purposes', 'guests.id', '=', 'purposes.guest_id')
        ->leftJoin('departments', 'purposes.department_id', '=', 'departments.id')
        ->select('guests.*')
        ->whereMonth('guests.check_in_time', $currentMonth)
        ->where('departments.id', $departmentId)
        ->distinct()
        ->get();

    $guestCount = $guests->count();

    return response()->json([
        'guests' => $guests,
        'count' => $guestCount,
    ]);
}

public function getGuestsByDepartmentLastMonth($departmentId)
{
    $lastMonth = Carbon::now()->subMonth()->month;
    $guests = DB::table('guests')
        ->leftJoin('purposes', 'guests.id', '=', 'purposes.guest_id')
        ->leftJoin('departments', 'purposes.department_id', '=', 'departments.id')
        ->select('guests.*')
        ->whereMonth('guests.check_in_time', $lastMonth)
        ->where('departments.id', $departmentId)
        ->distinct()
        ->get();

    $guestCount = $guests->count();

    return response()->json([
        'guests' => $guests,
        'count' => $guestCount,
    ]);
}



    public function guestBook(){
        $tgl = Carbon::now('Asia/Jakarta')->format('l, d F Y H:i');
        $departments = Department::pluck('department', 'id');
        return view('security.guest-book',compact('departments', 'tgl'));
    }

    public function store(Request $request) {
        // Validasi input data
        $request->validate([
            'nik' => 'required|string|max:20',
            'full_name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'institution' => 'nullable|string|max:255',
            'phone_number' => 'required|string|max:15',
            'number_of_people' => 'nullable|integer',
            'pic.*' => 'nullable|string|max:255', // Validate array of inputs
            'department.*' => 'nullable|exists:departments,id', // Validate department IDs exist in departments table
            'purpose.*' => 'nullable|string', // Validate array of inputs
            'janji_temu' => 'nullable|date_format:H:i' // Validate time format
        ]);
    
        $inputBy = Auth::user()->name; // Get the authenticated user's name
    
        // Cari tamu berdasarkan NIK
        $guest = Guest::where('nik', $request->nik)->first();
    
        if ($guest) {
            // Jika tamu sudah ada, update data
            $guest->update([
                'full_name' => $request->full_name,
                'address' => $request->address,
                'institution' => $request->institution,
                'phone_number' => $request->phone_number,
                'number_of_people' => $request->number_of_people,
                'janji_temu' => $request->janji_temu ? Carbon::parse($request->janji_temu)->format('H:i') : null
            ]);
    
            // Delete old purposes and add new ones
            // $guest->purposes()->delete();
            // if ($request->has('pic') && is_array($request->pic)) {
            //     $purposes = [];
            //     foreach ($request->pic as $index => $pic) {
            //         if (isset($request->department[$index]) && isset($request->purpose[$index])) {
            //             $purposes[] = [
            //                 'pic' => $pic,
            //                 'department_id' => $request->department[$index],
            //                 'purpose' => $request->purpose[$index]
            //             ];
            //         }
            //     }
            //     $guest->purposes()->createMany($purposes);
            // }
    
            return redirect()->back()->with('success', 'Data tamu berhasil diperbarui.');
        } else {
            // Jika tamu belum ada, buat data baru
            $guest = Guest::create([
                'nik' => $request->nik,
                'full_name' => $request->full_name,
                'address' => $request->address,
                'institution' => $request->institution,
                'phone_number' => $request->phone_number,
                'number_of_people' => $request->number_of_people,
                'check_in_time' => now('Asia/Jakarta'), // Using now() helper for current time
                'inputBy' => $inputBy,
                'janji_temu' => $request->janji_temu ? Carbon::parse($request->janji_temu)->format('H:i') : null,
                // 'created_at' => Carbon::now('Asia/Jakarta')->format('l, d F Y H:i')
            ]);
    
            if ($request->has('pic') && is_array($request->pic)) {
                $purposes = [];
                foreach ($request->pic as $index => $pic) {
                    if (isset($request->department[$index]) && isset($request->purpose[$index])) {
                        $purposes[] = [
                            'pic' => $pic,
                            'department_id' => $request->department[$index],
                            'purpose' => $request->purpose[$index]
                        ];
                    }
                }
                $guest->purposes()->createMany($purposes);
            }
    
            return redirect()->back()->with('success', 'Data tamu berhasil disimpan.');
        }
    }
    
    public function guestData(){
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        
        $data = DB::table('guests')
                ->whereMonth('check_in_time', $currentMonth)
                ->whereYear('check_in_time', $currentYear)
                ->orderBy('check_in_time', 'desc')
                ->get();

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
                    'department' => $purpose->department->department ?? '-', // Retrieve department name
                    'janji_temu' => $purpose->janji_temu ? Carbon::parse($purpose->janji_temu)->format('H:i') : '-',
                ];
            }),
            'status' => $guest->status ?? '-',
            'inputBy' => $guest->inputBy ?? '-',
            'validator' => $guest->validator ?? '-',
            'janji_temu' => $guest->janji_temu ? Carbon::parse($guest->janji_temu)->format('H:i') : '-',
        ]);
    }

    public function historyGuest(){
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
    
        $data = DB::table('guests')
                ->where(function($query) use ($currentMonth, $currentYear) {
                    $query->whereMonth('check_in_time', '!=', $currentMonth)
                          ->orWhereYear('check_in_time', '!=', $currentYear);
                })
                ->orderBy('check_in_time', 'desc')
                ->get();
        
        $tgl = Carbon::now('Asia/Jakarta')->format('l, d F Y H:i');
    
        return view('security.history-guest', compact('data', 'tgl'));
    }

    
    
}
