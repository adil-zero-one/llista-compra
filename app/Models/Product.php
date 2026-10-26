<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/*
| TEMPORARY stub — your teammate's real Product model replaces this one.
| ShoppingList::products() points to this class.
*/
class Product extends Model
{
    protected $fillable = ['shopping_list_id', 'name', 'completed'];
}
