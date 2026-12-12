<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'supplier';
    public $timestamps = false;
    protected $fillable = ['name','phone','address'];

    /** Телефон зберігається зашифрованим (AES); розшифровується функцією БД fn_decrypt. */
    public function getPhoneAttribute($value)
    {
        return $value === null || $value === '' ? $value : \DB::selectOne('SELECT fn_decrypt(?) AS p', [$value])->p;
    }
}
