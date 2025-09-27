<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoffeeShop extends Model
{
    use HasFactory;

    protected $table = 'coffee_shops';
    protected $primaryKey = 'id';

    protected $fillable = [
        'img', 'name', 
        'category', 'price', 'size' ]; 
}
