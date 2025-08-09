<?php

namespace App\Http\Controllers\DeepSeek;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\GhatDeepSeek;

class chatDeepSeek extends Controller
{
    protected $chatDeepSeek;
    
    public function __construct(GhatDeepSeek $chatDeepSeek){
        $this->chatDeepSeek = $chatDeepSeek;
    }

    public function index(){
        return view('deepSeek.index');
    }

    public function chat(Request $request){
        $request->validate([
            'message' => 'required|string|max:255',
        ]);

        $message = $request->input('message');

        // Call the chat method from the GhatDeepSeek service
        $response = $this->chatDeepSeek->sendMessege($message);

        return response()->json($response);
    }
}
