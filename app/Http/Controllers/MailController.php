<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail; // ← Bắt buộc phải có
use App\Mail\MailNotify; 

class MailController extends Controller
{
    public function index()
    {
        $data = [
            'subject' => 'CHECKOUT SENDMAIL',
            'body'=> 'Hello this is your bill!'
        ];
        try {
            Mail::to('dothingoctienma1@gmail.com')->send(new MailNotify($data));
            return response()->json(['Great check your mail box-TEST']);
        } catch (Exception $th) {
            return response()->json(['sorry']);
        }
    }

}
