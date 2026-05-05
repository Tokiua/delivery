<?php

namespace App\Http\Controllers;

use App\Models\DeliveryFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class DeliveryFileController extends Controller
{
    /**
     * Descarga segura del archivo.
     */
    public function download($id)
    {
        // Buscamos el archivo en la base de datos
        $file = DeliveryFile::findOrFail($id);
        
        // Obtenemos la ruta absoluta en el disco local
        $path = storage_path('app/public/' . $file->file_path);

        // Verificamos si el archivo existe físicamente
        if (!file_exists($path)) {
            abort(404, 'El archivo físico no existe en el servidor.');
        }

        // Retornamos la descarga con el nombre original
        return response()->download($path, $file->original_name);
    }

    /**
     * Eliminar el archivo de la DB y del disco.
     */
    public function destroy($id)
    {
        $file = DeliveryFile::findOrFail($id);

        // Seguridad: Solo el dueño de la entrega puede borrar archivos
        if ($file->delivery->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para borrar este archivo.');
        }

        // Borrar el archivo físico
        Storage::disk('public')->delete($file->file_path);
        
        // Borrar el registro de la base de datos
        $file->delete();

        return back()->with('success', 'Archivo eliminado correctamente.');
    }
}