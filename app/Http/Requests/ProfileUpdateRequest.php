<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required', 
                'string',
                'lowercase',
                'email',
                'max:100',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5048'],
        ];
    }

    public function messages(): array
    {
        return [
            // Pesan Error untuk Foto
            'photo.image' => 'File yang diunggah harus berupa gambar.',
            'photo.mimes' => 'Format foto profil harus berupa: jpg, jpeg, atau png.',
            'photo.max'   => 'Ukuran foto profil tidak boleh lebih dari 5 MB (5048 KB).',
            
            // Pesan Error untuk Nama & Email 
            // (Jaga-jaga kalau ada user iseng ngebobol atribut readonly lewat inspect element)
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max'      => 'Nama lengkap maksimal 100 karakter.',
            'email.required'=> 'Email wajib diisi.',
            'email.email'   => 'Format email tidak valid.',
            'email.max'     => 'Email maksimal 100 karakter.',
            'email.unique'  => 'Email ini sudah digunakan oleh pengguna lain.',
        ];
    }
}
