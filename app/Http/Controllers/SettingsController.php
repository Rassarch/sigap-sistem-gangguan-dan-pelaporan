<?php
// app/Http/Controllers/SettingsController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        return view('admin.settings');
    }
    
    public function update(Request $request)
    {
        $section = $request->input('section');
        
        switch ($section) {
            case 'general':
                // Handle company info
                if ($request->hasFile('company_logo')) {
                    $path = $request->file('company_logo')->store('logos', 'public');
                    // Save to config or database
                }
                break;
                
            case 'whatsapp':
                // Save WhatsApp settings
                break;
                
            case 'maps':
                // Save map settings
                break;
                
            case 'tickets':
                // Save ticket settings
                break;
        }
        
        return redirect()->back()->with('success', 'Pengaturan berhasil disimpan!');
    }
    
    public function clearCache(Request $request)
    {
        $type = $request->input('type');
        
        switch ($type) {
            case 'application':
                Artisan::call('cache:clear');
                break;
            case 'route':
                Artisan::call('route:clear');
                break;
            case 'view':
                Artisan::call('view:clear');
                break;
        }
        
        return response()->json(['success' => true, 'message' => 'Cache cleared!']);
    }
    
    public function backup()
    {
        // Implement database backup
        Artisan::call('backup:run');
        
        return redirect()->back()->with('success', 'Backup berhasil dibuat!');
    }
}