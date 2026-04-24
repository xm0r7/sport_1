<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Fillable Attributes
    |--------------------------------------------------------------------------
    | الحقول التي يمكن تعبئتها مباشرة من طلب HTTP
    */
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'position',
        'salary',
        'status',
        'hired_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | Appended Attributes
    |--------------------------------------------------------------------------
    | حقول محسوبة عند إرجاع البيانات (مثل full_name)
    */
    protected $appends = ['full_name'];

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    | إرجاع الاسم الكامل كخاصية جاهزة
    */
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    | كل موظف مرتبط بمستخدم واحد (User)
    | user_id يمثل حساب الدخول الخاص بالموظف
    */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
