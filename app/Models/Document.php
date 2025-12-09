<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'document_type_id','nim','name',
        'prodi','fakultas','payload',
        'attachment','status','reject_reason'
    ];

    protected $casts = [
    'payload' => 'array'
    ];


    public function type()
    {
        return $this->belongsTo(DocumentType::class);
    }
}
