<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\TestMail;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class FeatureTestController extends Controller
{
    public function mail()
    {

        $user = Auth::user();
        
        Mail::to($user->email)->send(new TestMail($user));
        return redirect()->route('dashboard');
    }
}
