<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PassResetController extends Controller
{
    function ResetPassword(){
        return view('frontend.author.pass_reset_req');
    }
}
