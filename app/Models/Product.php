<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'price',
        'description',
        'category_id',
        'image',
        'rate',
        'count'
    ];

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function scopeFilter($query, array $filters){
        if ($filters['search'] ?? false) {
            $query->where(function ($q) {
                $q->where('title','like', '%'.request('search').'%')
               ->orWhere('description','like', '%'.request('search').'%');
            });
        } 
        
    }

}
