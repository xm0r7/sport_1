<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;


class UpdateEmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
{
    return Auth::check() && Auth::user()->can('employees.update');
}

public function rules(): array
{
    $id = $this->route('employee'); // من الراوت المربوط
    return [
        'first_name' => ['required','string','max:100'],
        'last_name'  => ['required','string','max:100'],
        'email'      => ['required','email','max:150',"unique:employees,email,{$id}"],
        'phone'      => ['nullable','string','max:30'],
        'position'   => ['nullable','string','max:150'],
        'salary'     => ['nullable','numeric','min:0'],
        'hired_at'   => ['nullable','date'],
        'active'     => ['nullable','boolean'],
    ];
}

}
