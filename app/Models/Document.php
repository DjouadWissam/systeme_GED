<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    public function bureau()
{
   
    return $this->belongsTo(Bureau::class);
}
protected $fillable = [
    'titre',
    'bureau_id',
    'pdf_path',
    'type'
];
}
