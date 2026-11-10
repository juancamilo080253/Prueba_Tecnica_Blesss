<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'sku',
        'name',
        'base_price',
        'description',
        'is_active'
    ];

    // Relación con el inventario (Un producto tiene muchas variantes en inventories)
    public function variants()
    {
        return $this->hasMany(Variant::class);
    }

    // recomendado: Suma total de stock
    public function getTotalStockAttribute()
    {
        return $this->variants->sum('stock');
    }

    // Accesor para obtener el precio listo para mostar en la vista, formateado como moneda
    protected function formattedPrice(): Attribute {
        return Attribute::make(
            //                  number_format($numero, $decimales, $separador_decimal, $separador_miles)
            get: fn() => '$ ' . number_format($this->base_price, 0, ',', '.') 
        );
    }

}
