<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;
use Milon\Barcode\DNS1D;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'code',
        'description',
        'image',
        'price',
        'is_active'
    ];

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function stock(): HasOne
    {
        return $this->hasOne(Stock::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function stockOpnames(): HasMany
    {
        return $this->hasMany(StockOpname::class);
    }

    // Auto generate code unik
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->code)) {
                do {
                    $code = 'PRD-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
                } while (self::where('code', $code)->exists());

                $product->code = $code;
            }
        });

        // Generate barcode image otomatis
        static::created(function ($product) {
            $folder = storage_path('app/public/barcodes');
            if (!file_exists($folder)) mkdir($folder, 0777, true);

            $generator = new DNS1D();
            $barcodeBase64 = $generator->getBarcodePNG($product->code, 'C39', 3, 50);
            file_put_contents("{$folder}/{$product->code}.png", base64_decode($barcodeBase64));
        });
    }
}
