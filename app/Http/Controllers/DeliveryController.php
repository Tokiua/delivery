<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DeliveryController extends Controller
{
    public function create() {
        return view('deliveries.create');
    }

    public function store(Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'files.*' => 'required|file|max:20480', // Máximo 20MB por archivo
        ]);

        $delivery = Delivery::create([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => Auth::id(),
            'tenant_id' => Str::slug(Auth::user()->name),
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                // Guarda el archivo en storage/app/public/deliveries
                $path = $file->store('deliveries/' . $delivery->uuid, 'public');
                
                $delivery->files()->create([
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'file_size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                ]);
            }
        }

        return redirect()->route('dashboard')->with('success', 'Página de entrega creada.');
    }
}