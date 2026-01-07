<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

   protected $fillable = [
    'vendor_id',
    'name',
    'price',
    'category_id',
    'subcategory_id',
    'brand_id', // <-- add this
    'quantity',
    'description',
    'image',
];
    protected $casts = [
        'price' => 'decimal:2',
        'quantity' => 'integer',
    ];
// In Product.php
public function brand()
{
    return $this->belongsTo(Brand::class);
}

public function category()
{
    return $this->belongsTo(Category::class);
}

public function subcategory()
{
    return $this->belongsTo(Subcategory::class);
}

    public function reviews() {
        return $this->hasMany(Review::class);
    }

    // Optional helpers
    public function getCategoryNameAttribute() {
        return $this->category ? $this->category->name : null;
    }

    public function getSubcategoryNameAttribute() {
        return $this->subcategory ? $this->subcategory->name : null;
    }
    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }
    
}

