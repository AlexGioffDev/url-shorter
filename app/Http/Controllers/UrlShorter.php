<?php

namespace App\Http\Controllers;

use App\Models\Url;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UrlShorter extends Controller
{


    function redirect($code)
    {
        $url = Url::where('short_code', $code)->first();


        if(!$url)
        {
            abort(404, 'Short URL not found');
        }
        return redirect()->away($url->original_url);
    }

    function create(Request $request)
    {
        $validated = $request->validate([
            'original_url' => 'required|url'
        ]);


        $code = $this->generateCode();

        $url = Url::create([
            'short_code' => $code,
            'original_url' => $validated['original_url']
         ]);

        return redirect('/', 302);
    }


    private function generateCode(): string
    {
        do{
            $code = Str::random(6);
        }while(Url::where('short_code', $code)->exists());

        return $code;
    }
}
