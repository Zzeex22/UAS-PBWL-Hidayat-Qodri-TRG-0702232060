<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    public function index()
    {
        if (!session()->has('user_id')) {
            return redirect('/');
        }

        $events = DB::table('events')->get();
        return view('events.events', compact('events'));
    }

    public function store(Request $request)
    {
        DB::table('events')->insert([
            'nama_event' => $request->nama_event,
            'tanggal' => $request->tanggal
        ]);

        return redirect('/events');
    }

    public function edit($id)
    {
        if (!session()->has('user_id')) {
            return redirect('/');
        }

        $event = DB::table('events')->where('id', $id)->first();
        return view('edit_event', compact('event'));
    }

    public function delete($id)
    {
        DB::table('events')->where('id', $id)->delete();
        return redirect('/events');
    }

}
