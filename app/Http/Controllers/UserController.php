<?php

namespace App\Http\Controllers;


use App\Events\TestingMail;
use Illuminate\Support\Facades\Event;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        Event::dispatch(new TestingMail(1));
        dd("mail has been sent successfully");
    }
}
