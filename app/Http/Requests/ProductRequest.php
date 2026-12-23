<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:99999'],
            'category' => ['required', 'string', 'max:100'],
            'brand' => ['required', 'string', 'max:100'],
            // Vähemalt üks suurus, mitu eraldatakse komaga.
            'sizes' => ['required', 'string', 'max:255', 'regex:/[^\s,]/'],
            'is_popular' => ['boolean'],
            'images' => ['array', 'max:6'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_images' => ['array'],
            'remove_images.*' => ['integer'],
        ];
    }

    protected function prepareForValidation(): void
    {
        // Eestis kirjutatakse hind komaga: 64,90
        if (is_string($this->price)) {
            $this->merge(['price' => str_replace(',', '.', trim($this->price))]);
        }
    }

    /** @return list<string> */
    public function sizeList(): array
    {
        return collect(explode(',', $this->validated('sizes')))
            ->map(fn ($size) => trim($size))
            ->filter(fn ($size) => $size !== '')
            ->unique()->values()->all();
    }
}
