<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard(){
        return view('admin.dashboard.main');
    }

    public function createAdminPage(){
        return view('admin.account.newAdmin');
    }

    public function createAdmin(Request $request){
        $this->checkValidation($request);
    User::create([
        'name' => $request->name,
        'email'=> $request->email,
        'role' => 'admin',
        'password' => Hash::make($request->password),

    ]);
    return back();
    }

    public function checkValidation($request){
        $request->validate([
            'name' =>'required',
            'email'=> 'required',
            'password' => 'required',
            'confirmPassword' =>'required'
        ],
        [
            'name.required' => 'enter Name'
        ]
    );
    }

    public function adminList(){
        $admin = User::select('id','profile','name','nickname','email','address','phone','role','created_at','provider')
            ->whereIn('role',['admin','superadmin'])
            ->when(request('searchKey'),function($query){
                $query->whereAny(['name','nickname','email','address','phone'],'like','%'.request('searchKey').'%');
            })
            ->paginate(5);
    return view('admin.account.adminList',compact('admin'));
    }

    public function adminDeleteList($id){
        User::where('id',$id)->delete();
        return back();
    }
}
