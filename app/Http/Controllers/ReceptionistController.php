<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\Employee;

use App\Models\User;

class ReceptionistController extends Controller
{
    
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

        $data = DB::table('users')
            ->leftJoin('HR_IBT.PERSON.Photo', 'users.id', '=', 'HR_IBT.PERSON.Photo.PersonId')
            ->select('users.*', 'HR_IBT.PERSON.Photo.Image as photo')
            ->get();
            


        $tgl = Carbon::now('Asia/Jakarta')->format('l, d F Y H:i');
        $employees = Employee::query()
            ->select([
                'e.Id', 'e.PersonId', 'e.IdCard', 'e.StartDate', 'e.EndDate',
                'e.CreatedBy', 'e.CreatedDate', 'e.ModifiedBy', 'e.ModifiedDate',
                'e.Email', 'e.HomeBase', 'p.Name', 'p.NickName', 'p.DateofBirth',
                'p.PlaceofBirth', 'p.Gender', 'p.BloodType', 'p.Religion',
                'p.Ethnic', 'p.Citizenship', 'p.MaritalStatus',
                'eo.OfficeLocationId', 'eo.DepartmentId',
                'eo.StartDate AS OccupationStartDate', 'eo.EndDate AS OccupationEndDate',
                'eo.OccupationName', 'eo.EmploymentStatusId', 'eo.SupervisorId',
                'sPerson.Name AS SupervisorName', 'eo.Subject',
                'l.Code AS OfficeLocationCode', 'l.Name AS OfficeLocationName',
                'd.Code AS DepartmentCode', 'd.Name AS DepartmentName',
                'es.Description AS Status', 'e.EmployeeInActiveTypeId',
                'e.EmployeeInActiveRemarks', 'eiat.Description AS EmployeeInActiveTypeDescription',
                \DB::raw("CASE WHEN p.DateOfBirth IS NULL THEN '' ELSE CAST(CAST(datediff(DAY, p.DateOfBirth, GetDate()) / (365.23076923074) AS int) AS varchar(3)) END AS Age")
            ])
            ->from('EMPLOYEE.Employee AS e')
            ->leftJoin('EMPLOYEE.GetCurrentOccupation AS eo', 'e.Id', '=', 'eo.EmployeeId')
            ->leftJoin('PERSON.Person AS p', 'e.PersonId', '=', 'p.Id')
            ->leftJoin('EMPLOYEE.InActiveType AS eiat', 'e.EmployeeInActiveTypeId', '=', 'eiat.Id')
            ->leftJoin('MASTER.Location AS l', 'eo.OfficeLocationId', '=', 'l.Id')
            ->leftJoin('MASTER.Department AS d', 'eo.DepartmentId', '=', 'd.Id')
            ->leftJoin('MASTER.EmploymentStatus AS es', 'eo.EmploymentStatusId', '=', 'es.Id')
            ->leftJoin('EMPLOYEE.Employee AS supervisor', 'eo.SupervisorId', '=', 'supervisor.Id')
            ->leftJoin('PERSON.Person AS sPerson', 'sPerson.Id', '=', 'supervisor.PersonId')
            ->select('e.PersonId','p.Name')
            ->where(function ($query) {
                $query->where('eo.DepartmentId', 5)
                      ->where('e.EmployeeInActiveTypeId', 0);
            })
            ->orWhere('eo.DepartmentId', 21)
            ->get();
          

        return view('security.register',compact('data', 'tgl','employees'));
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
            // 'id' => $request->PersonId,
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

    public function checkUnique(Request $request)
    {
        $field = $request->input('field'); // 'username' atau 'email'
        $value = $request->input('value');

        // Cek apakah nilai dari field (username atau email) sudah ada dalam database
        $exists = User::where($field, $value)->exists();

        if ($exists) {
            return response()->json(['error' => true, 'message' => ucfirst($field) . ' already taken']);
        }

        return response()->json(['error' => false]);
    }

}
