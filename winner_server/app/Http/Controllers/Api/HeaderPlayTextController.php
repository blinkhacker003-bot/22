<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HeaderPlayText;
use Illuminate\Http\Request;

class HeaderPlayTextController extends Controller
{
    public function index(){
        $header_play_texts = HeaderPlayText::all();
        return response()->json([
            'result' => count($header_play_texts),
            'status' => 200,
            'message' => 'success',
            'data' => $header_play_texts
        ]);
    }
}
