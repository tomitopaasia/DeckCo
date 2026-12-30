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

    /** Näidispiltidel on ka väiksem fail telefoni jaoks: nimi-800.webp ja nimi-400.webp. */
    public function srcset(): ?string
    {
        $small = $this->smallPath();

        return $small ? Storage::disk('public')->url($small).' 400w, '.$this->url().' 800w' : null;
    }

    /** Kustutab nii andmebaasi rea kui ka pildifailid. */
    public function deleteWithFile(): void
    {
        $this->delete();
        Storage::disk('public')->delete(array_filter([$this->path, $this->smallPath()]));
    }

    private function smallPath(): ?string
    {
        return str_ends_with($this->path, '-800.webp') ? str_replace('-800.webp', '-400.webp', $this->path) : null;
    }
}
