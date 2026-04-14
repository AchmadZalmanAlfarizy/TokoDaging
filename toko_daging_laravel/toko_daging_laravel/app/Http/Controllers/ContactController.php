<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function send(Request $request)
    {
        $userId = auth()->id();

        if (!$userId) {
            return redirect()->route('login');
        }

        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'number'  => 'required',
            'message' => 'required|string',
        ]);

        // cek apakah pesan yang sama sudah pernah dikirim
        $exists = DB::table('message')
            ->where('user_id', $userId)
            ->where('name', $data['name'])
            ->where('email', $data['email'])
            ->where('number', $data['number'])
            ->where('message', $data['message'])
            ->exists();

        if ($exists) {
            return back()->with('message', 'message sent already!');
        }

        DB::table('message')->insert([
            'user_id' => $userId,
            'name'    => $data['name'],
            'email'   => $data['email'],
            'number'  => $data['number'],
            'message' => $data['message'],
        ]);

        return back()->with('message', 'message sent successfully!');
    }
}
