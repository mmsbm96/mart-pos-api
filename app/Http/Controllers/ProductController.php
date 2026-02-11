<?php

namespace App\Http\Controllers;

class ProductController
{
    public function index()
    {
        header('Content-Type: application/json');
        echo json_encode([
            ['id'=>1,'name'=>'Sample Product','price'=>9.99]
        ]);
    }
}
