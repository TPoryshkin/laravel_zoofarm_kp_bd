<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'employee';
    public $timestamps = false;
    protected $fillable = ['full_name','position','phone','hire_date'];

    protected $casts = ['hire_date' => 'date'];

    /** Телефон зберігається зашифрованим (AES); розшифровується функцією БД fn_decrypt. */
    public function getPhoneAttribute($value)
    {
        return $value === null || $value === '' ? $value : \DB::selectOne('SELECT fn_decrypt(?) AS p', [$value])->p;
    }
}
