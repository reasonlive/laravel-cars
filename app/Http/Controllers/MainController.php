<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Brand;

class MainController extends Controller
{
    
    public function index(){
        return view('welcome');
    }
}