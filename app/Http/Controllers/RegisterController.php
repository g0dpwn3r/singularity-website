<?php
/**
 * Created by PhpStorm.
 * User: satan
 * Date: 18-5-2018
 * Time: 19:41
 */

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Collective\Html\HtmlFacade;
use App\Http\Requests\ContactFormRequest;
use Illuminate\Routing\Redirector;


class RegisterController extends Controller
{
    public function index() {
        return view('register');
    }

    public function register(Request $request)  {

    }

    public function checkemail(Request $request)    {

    }
}