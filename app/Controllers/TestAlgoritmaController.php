<?php

namespace App\Controllers;

class TestAlgoritmaController extends BaseController
{
    public function index()
    {
        helper('algoritma');
        
        $data = [
            'title'   => 'Test Algoritma - Technical Test',
            'results' => test_algoritma_php()
        ];

        return view('test_algoritma', $data);
    }
}
