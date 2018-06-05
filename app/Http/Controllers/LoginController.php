<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegisterController;
use Illuminate\Http\Response;
use App\UserData;


class LoginController extends Controller
{
    public function index(Request $request) {
        if($request->session()->get('isAuth') == hash( 'sha512','true'))    {
            return view('login', ['profileSwitch' => 'true']);
        }   else    {
            return view('login', ['profileSwitch' => 'false']);
        }
    }

    public function login(Request $request) {

        $ud = new UserData();
        $ud->email = $request->input('email');
        $ud->password = $request->input('password');
        $ret = $ud->login($request);
        if($ret == true)    {
            $request->session()->put('isAuth', hash( 'sha512','true'));
            echo $ret;
        }   else    {
            echo $ret;
        }
    }
}
