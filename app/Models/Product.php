<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'name', 'description', 'price', 'stock', 'min_age'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Виклик SQL-функції (Критерій 8)
    public function getAgeGroupAttribute()
    {
        $result = DB::select("SELECT fn_GetAgeCategory(?) as age_cat", [$this->min_age]);
        return $result[0]->age_cat ?? 'Універсальна';
    }
}
