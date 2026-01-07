<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    // Mass assignable fields
    protected $fillable = ['name', 'slug', 'subcategory_id'];

    // Relationship: Brand has many Products
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Relationship: Brand belongs to a Subcategory
     */
    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    /**
     * Optional helper to get parent category
     */
    public function category()
    {
        return $this->subcategory ? $this->subcategory->category : null;
    }

    /**
     * Accessor for status text
     */
  
}
