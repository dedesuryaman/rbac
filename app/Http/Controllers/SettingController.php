<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


use App\Models\Setting;

class SettingController extends Controller
{
   public function index()
    {
    return view('settings.index', [
    'settings' => Setting::paginate(10)
    ]);
    }


    public function create()
    {
    return view('settings.form');
    }


    public function store(Request $request)
    {
    $request->validate([
    'key' => 'required|unique:settings',
    'value' => 'nullable',
    'type' => 'required'
    ]);


    Setting::create($request->all());
    cache()->flush();


    return redirect()->route('settings.index');
    }


    public function edit(Setting $setting)
    {
    return view('settings.form', compact('setting'));
    }


    public function update(Request $request, Setting $setting)
    {
        $request->validate([
        'key' => 'required|unique:settings,key,'.$setting->id,
        'type' => 'required'
        ]);


     $setting->update($request->all());
        cache()->flush();


     return redirect()->route('settings.index');
    }


    public function destroy(Setting $setting)
    {
    $setting->delete();
    cache()->flush();


    return back();
    }
}