<?php

namespace App\Http\Requests\Pengeluaran;

use App\Http\Requests\BaseRequest;

class StorePengeluaranRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'tanggal'    => 'required|date',
            'keterangan' => 'required|string',
            'jumlah'     => 'required|string|max:255|regex:/^[0-9]+$/',
            'bukti'      => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal.required'    => 'Tanggal tidak boleh kosong.',
            'keterangan.required' => 'Keterangan tidak boleh kosong.',
            'jumlah.required'     => 'Jumlah tidak boleh kosong.',
            'jumlah.regex'        => 'Jumlah harus berupa angka saja.',
            'bukti.mimes'         => 'Bukti harus berupa file JPG, PNG, atau PDF.',
            'bukti.max'           => 'Ukuran bukti maksimal 2 MB.',
        ];
    }
}
