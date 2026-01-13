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
        'tanggal'    => $request->tanggal,
        'lokasi'     => $request->lokasi,
        ]);

        return redirect('/events');
    }

public function edit($id)
{
    if (!session()->has('user_id')) {
        return redirect('/');
    }

    $event = DB::table('events')->where('id', $id)->first();
    return view('events_edit', compact('event'));
}

public function update(Request $request, $id)
{
    DB::table('events')->where('id', $id)->update([
        'nama_event' => $request->nama_event,
        'tanggal'    => $request->tanggal,
        'lokasi'     => $request->lokasi,
    ]);

    return redirect('/events');
}

    public function delete($id)
    {
        DB::table('events')->where('id', $id)->delete();
        return redirect('/events');
    }

}
