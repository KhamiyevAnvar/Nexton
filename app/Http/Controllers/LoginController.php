<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class LoginController extends Controller
{
   public function loginPage()
   {

      // Auth::attempt(['firstname' => 'Admin', 'lastname' => 'Admin', 'password' => '$2y$12$/bVHmcs8heHjh0iV8CpdseHpGD.sPzaMLFJuDOnJtlQ50uoianrRu']);
      // $checkData = Auth::check();
      // $user = auth()->user()->role;
      // return  $user;

      return view("login");
   }

   public function login(LoginRequest $request)
   {

      // User::query()->create([
      //    'firstname' => $request->firstname, 
      //    'lastname' => $request->lastname,
      //    'phone' => $request->phone,
      //    'photo' => $request->photo,
      //    'email' => $request->email,
      //    'password' => $request->password,
      // ]);

      Auth::attempt(['email' => $request->email, 'password' => $request->password]);

      if (auth()->check()  && auth()->user()->role == 1) {
         return to_route("admin.products.index");
      }

      if (auth()->check()) {
         return to_route("productDetailPage");
      }

      return to_route("loginPage");
   }

   public function logout()
   {

      Auth::logout();

      return to_route("productPage");
   }
}
