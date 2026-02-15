<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // Load JSON data
        $json = file_get_contents(ROOTPATH . 'data/content.json');
        $data = json_decode($json, true);

        return view('home', $data);
    }
}
