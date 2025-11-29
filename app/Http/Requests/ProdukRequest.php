<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProdukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // atau auth()->check() kalau butuh login
    }

    public function rules(): array
    {
        return [
            'nama'        => 'required|string|max:255',
            'harga'       => 'required|integer|min:0',
            'deskripsi'   => 'nullable|string',
            'kategori_id' => 'nullable|exists:kategoris,id',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama produk wajib diisi.',
            'harga.required' => 'Harga wajib diisi.',
            'kategori_id.exists' => 'Kategori tidak valid.',
        ];
    }
}