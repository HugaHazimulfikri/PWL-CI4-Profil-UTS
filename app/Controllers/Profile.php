<?php

namespace App\Controllers;

class Profile extends BaseController
{
    public function index()
    {
    
        $session = session();
        

        return view('v_profile');
    }
}