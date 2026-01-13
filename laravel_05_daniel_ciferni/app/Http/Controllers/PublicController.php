<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;



class PublicController extends Controller
{
    public function homepage(){
        return view('welcome');
    }

    public function reserve(){
        return view('reserve');
    }

    public function thankYou(){
        return view('thank-you');
    }

    public function contactUs(Request $request){
        $name = $request->input('username');
        $email = $request->input('email');
        $usermessage = $request->input('message');

        Mail::to($email)->send(new ContactMail($name, $email, $usermessage));

        return redirect()->route('thank.you');


    }

    
}
