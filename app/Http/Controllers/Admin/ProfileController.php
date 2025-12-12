<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function changePasswordPage(){
        return view('admin.profile.changePassword');
    }

    public function changePassword(Request $request){

        $userPassword = Auth::user()->password;
        $this -> checkValidate($request);
        if(Hash::check($request->oldPassword,$userPassword)){


        User::where('id',Auth::user()->id)->update([
         'password' => Hash::make($request->newPassword)
        ]
        );
        return back();
        }

    }

    public function checkValidate($request){
        $request->validate([
            'newPassword' =>'required',
            'oldPassword' => 'required|min:6|max:12',
            'confirmPassword' =>'required|min:6|max:12|same:newPassword',
        ]);
    }
    public function checkValidateProfile($request){
        $request->validate([
            'name' =>'required',
            'email' => 'required'
        ]);
    }

    public function editProfile(){
        return view('admin.profile.edit');
    }

    public function updateProfile(Request $request){
        $this->checkValidateProfile($request);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address
        ];

        if($request->hasFile('image')){

            if(file_exists(public_path('profile/'.Auth::user()->profile))){
                unlink(public_path('profile/'.Auth::user()->profile));


            }
            $filePhoto = uniqid().$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path().'/profile/',$filePhoto);
            $data['profile'] = $filePhoto;
        }
    else{

        $data['profile'] = Auth::user()->profile;
    }

    User::where('id',Auth::user()->id)->update($data);
    return back();
    }
}
