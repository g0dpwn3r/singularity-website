<?php
/**
 * Created by PhpStorm.
 * User: satan
 * Date: 18-5-2018
 * Time: 19:41
 */

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\UserData;
use Dotenv\Validator;
use Collective\Html\HtmlFacade;
use App\Http\Requests\ContactFormRequest;
use Illuminate\Routing\Redirector;


class RegisterController extends Controller
{
    public function index(Request $request) {
        if($request->session()->get('isAuth') == 'true')    {
            return view('register', ['profileSwitch' => 'true']);
        }   elseif($request->session()->get('isAuth') == 'false')   {
            return view('register', ['profileSwitch' => 'false']);
        }   else    {
            return view('register', ['profileSwitch' => 'false']);
        }
    }

    public function register(Request $request)  {
        $ud = new UserData();
        $ud->email = $request->input('email');
        $ud->password = $request->input('password');
        $ud->firstname = $request->input('firstname');
        $ud->lastname = $request->input('lastname');
        $ud->midlename = $request->input('midlename');
        $ud->appversion = $request->input('appversion');
        $data = $ud->registerUser();
        echo $data;
    }

    public function checkemail(Request $request)    {
        $ud = new UserData();
        $ud->email = $request->input("email");
        $data = $ud->checkEmail();
        echo $data;
    }
}