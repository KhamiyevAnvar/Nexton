<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\Info\InfoRequest;
use App\Models\User;
use Illuminate\Http\Request;

class InfoController extends Controller
{
    public static function index(Request $request)
    {

        $user = User::query()
            ->where('id', auth()->id())
            ->first();

        // return $user->photo;
        return view('user.info.index', compact('user'));
    }


    public  function update(InfoRequest $request)
    {


        if ($request->photo != null) {
            $photo = $this->saveUserPhoto($request->photo);
        }

        User::query()
            ->where('id', auth()->id())
            ->update([
                'firstname' => $request->firstname,
                'lastname' => $request->lastname,
                'phone' => $request->phone,
                'email' => $request->email,
                'photo' => $photo ?? auth()->user()->photo,
            ]);

        return back()->with('success', 'Melumatlar yenilendi');
    }

    private  function  saveUserPhoto($photo)
    {

        $year = date("Y");
        $month = date("m");
        $day = date("d");

        // $photo->extension()
        $filename = uniqid() . "." . pathinfo($photo, PATHINFO_EXTENSION); //image new name

        // database
        $filenameWithUpload = "/storage/users/$year/$month/$day/$filename"; //image location

        // server
        $photo->storeAs("/public/users/$year/$month/$day", $filename); //image save location

        return  $filenameWithUpload;
    }
}
