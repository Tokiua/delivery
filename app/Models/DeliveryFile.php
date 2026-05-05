<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryFile extends Model
{
    use HasFactory;

    // Campos que permitimos llenar masivamente
    protected $fillable = [
        'delivery_id', 
        'file_path', 
        'original_name', 
        'file_size', 
        'mime_type'
    ];

    /**
     * Relación inversa: Un archivo pertenece a una entrega.
     */
    public function delivery()
    {
        return $this->belongsTo(Delivery::class);
    }
}