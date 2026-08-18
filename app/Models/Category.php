<?php

namespace App\Models;
use App\Traits\Translatable;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //
    use Translatable;
    public function getTranslatableAttributes():array
    {
        return ['name', 'description'];
    }      
    // protected $translatable = ['name', 'description'];
    protected $fillable = ['name', 'description'];
    protected $guarded = ['created_at', 'updated_at'];


    public function products()
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }
}
