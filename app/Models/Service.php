<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
    
    class Service extends Model
    {
        use HasFactory;
    
    
        protected $fillable = [
            'title',
            'image',
            'service_type'
        ];
    
    public function getTypeNameAttribute()
    {
        $types = [
            1 => 'Property Acquisition',
            2 => 'Property Investment',
            3 => 'DIY & Technical Support',
            4 => 'CAD Drawings',
        ];
    
        return $types[$this->service_type] ?? 'Unknown';
    }
    
    }