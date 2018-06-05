<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class UserData extends Model
{
    public $email = "";
    public $password = "";
    public $firstname = "";
    public $lastname = "";
    public $midlename = "";
    public $appversion = "";

    protected $fillable = [ 'email', 'password', 'salt', 'firstname', 'lastname', 'midlename', 'appversion' ];

    public function checkEmail()    {
        $dbEmail = DB::table('user')->where('email', $this->email);
        return $dbEmail->email;
    }

    public function registerUser()  {

        $salt = hash('sha512',$this->incrementalHash());
        $password  = hash('sha512', $this->password.$salt);
        DB::table('info')->insert(['firstname' => $this->firstname, 'lastname' => $this->lastname, 'midlename' => $this->midlename, 'appversion' => $this->appversion]);
        DB::table('user')->insert(['email' => $this->email, 'password' => $password, 'salt' => $salt]);
    }

    public function login(Request $request) {
        $dbData = DB::table('user')->where('email', $this->email)->first();
        $request->session()->put('id', $dbData->id);
        $dbpassword = $dbData->password;
        $dbsalt = $dbData->salt;


        if(hash('sha512', $this->password.$dbsalt) == $dbpassword)  {
            return true;
        }   else {
            return false;
        }
    }

    private function incrementalHash($len = 20){
        $charset = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz";
        $base = strlen($charset);
        $result = '';

        $now = explode(' ', microtime())[1];
        while ($now >= $base){
        $i = $now % $base;
        $result = $charset[$i] . $result;
        $now /= $base;
        }
        return substr($result, -5);
    }

    public function getserial(Request $request) {
        $id = $request->session()->get('id');
        $serial = DB::table('serial')->where('id', $id)->value('serial');
        return $serial;
    }


    public function getUserData(Request $request)   {
        $id = $request->session()->get('id');
        $user = DB::table('user')->where('id', $id);
        $info = DB::table('info')->where('id', $id);
        return array($user->email, $info->firstname, $info->lastname, $info->midlename, $info->appversion);

    }

}
