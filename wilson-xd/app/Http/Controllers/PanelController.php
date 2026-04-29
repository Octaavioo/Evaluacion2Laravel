<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PanelController extends Controller
{

    public function index()
    {
        $user = Auth::user();

        return view('panel.index', compact('user'));
    }


    public function update(Request $request)
    {
        $user = Auth::user();

        $user->avatar = $request->avatar;
        $user->wallpaper = $request->wallpaper;

        $user->save();

        return back();
    }
}
