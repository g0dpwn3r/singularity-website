<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Collective\Html\HtmlFacade;
use App\Http\Requests\ContactFormRequest;
use Illuminate\Routing\Redirector;

class HomeController extends Controller
{
    public function index(Request $request) {
      return view('home');
    }

    public function store(ContactFormRequest $request) {
        return Redirect()->action('HomeController@index', ['message' => 'Thanks for contacting us!']);
    }
}
