<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ProductImage extends Model
{
    protected $fillable = ['path'];

    public function url(): string
    {
        return Storage::disk('public')->url($this->path);
    }

    /** Kustutab nii andmebaasi rea kui ka pildifaili. */
    public function deleteWithFile(): void
    {
        $this->delete();
        Storage::disk('public')->delete($this->path);
    }
}
