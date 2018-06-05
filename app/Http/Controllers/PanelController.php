<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\UserData;

class PanelController extends Controller
{
    public function index(Request $request) {
        if($request->session()->get('isAuth') == 'true')    {
            $data = $this->getUserData();
            return view('controllpanel', ['email' => $data[0], 'firstname' => $data[1], 'lastname' => $data[2], 'midlename' => $data[3], 'appversion', $data[4]]);
        }   else    {
            redirect('home');
        }
    }

    public function logout(Request $request)    {
        $request->session()->put('isAuth', 'false');
    }

    public function serial()    {
        $ud = new UserData();
        $ud->getSerial();
    }

    private function getUserData()  {
        $us = new UserData();
        return $us->getUserData();
    }
}
