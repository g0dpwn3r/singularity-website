<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Collective\Html\HtmlFacade;
use App\Http\Requests\ContactFormRequest;
use Illuminate\Routing\Redirector;

class HomeController extends Controller
{
    public function index(Request $request) {
        if($request->session()->get('isAuth') == hash( 'sha512','true'))    {
            return view('home', ['profileSwitch' => 'true']);
        }   else    {
            return view('home', ['profileSwitch' => 'false']);
        }
    }

    public function store(ContactFormRequest $request) {
        return Redirect()->action('HomeController@index', ['message' => 'Thanks for contacting us!']);
    }
}
