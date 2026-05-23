<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bureau extends Model
{
    public function documents()
{
    return $this->belongsToMany(Document::class, 'bureau_document', 'bureau_id', 'document_id');
}
}
