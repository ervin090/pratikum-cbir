<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    /**
     * Kolom yang boleh diisi melalui mass assignment.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
        'image_path',
        'features',
    ];

    /**
     * Konversi tipe atribut otomatis.
     * Kolom "features" disimpan sebagai JSON di database, tetapi dibaca sebagai array di PHP.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'features' => 'array',
        ];
    }
}