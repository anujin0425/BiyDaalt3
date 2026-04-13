<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:150',
            'price' => 'required|numeric|min:0',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'Номын гарчиг',
            'author' => 'Зохиолч',
            'price' => 'Үнэ',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute заавал бөглөх шаардлагатай.',
            'numeric' => ':attribute зөвхөн тоо байх ёстой.',
            'date' => ':attribute буруу форматтай байна.',
        ];
    }
}