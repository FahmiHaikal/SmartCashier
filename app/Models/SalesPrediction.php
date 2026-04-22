<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesPrediction extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_id',
        'prediction_date',
        'predicted_demand',
        'confidence_level',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'prediction_date' => 'date',
            'predicted_demand' => 'integer',
            'confidence_level' => 'decimal:2',
        ];
    }

    /**
     * Get the product that owns the sales prediction.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
