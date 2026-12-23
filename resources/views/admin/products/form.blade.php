@extends('layouts.admin')
@section('title', $product->exists ? 'Muuda toodet' : 'Lisa toode')
@section('content')
    <form method="post" enctype="multipart/form-data"
          action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf
        @if ($product->exists) @method('PUT') @endif

        <label for="name">Nimi</label>
        <input id="name" name="name" value="{{ old('name', $product->name) }}" required maxlength="255">
        @error('name') <p class="error">{{ $message }}</p> @enderror

        <label for="description">Kirjeldus</label>
        <textarea id="description" name="description" rows="5" required>{{ old('description', $product->description) }}</textarea>
        @error('description') <p class="error">{{ $message }}</p> @enderror

        <label for="price">Hind (€)</label>
        <input id="price" name="price" inputmode="decimal" value="{{ old('price', $product->price) }}" required>
        @error('price') <p class="error">{{ $message }}</p> @enderror

        <label for="category">Kategooria</label>
        <input id="category" name="category" list="categories" value="{{ old('category', $product->category?->name) }}" required>
        <datalist id="categories">@foreach ($categories as $name)<option value="{{ $name }}">@endforeach</datalist>
        <p class="hint">Vali olemasolev või kirjuta uus.</p>
        @error('category') <p class="error">{{ $message }}</p> @enderror

        <label for="brand">Bränd</label>
        <input id="brand" name="brand" list="brands" value="{{ old('brand', $product->brand?->name) }}" required>
        <datalist id="brands">@foreach ($brands as $name)<option value="{{ $name }}">@endforeach</datalist>
        @error('brand') <p class="error">{{ $message }}</p> @enderror

        <label for="sizes">Suurused</label>
        <input id="sizes" name="sizes" value="{{ old('sizes', implode(', ', $product->sizes ?? [])) }}" required>
        <p class="hint">Eralda komaga, näiteks S, M, L.</p>
        @error('sizes') <p class="error">{{ $message }}</p> @enderror

        <label class="check"><input type="checkbox" name="is_popular" value="1" @checked(old('is_popular', $product->is_popular))> Näita avalehe slaideris</label>

        @if ($product->images->isNotEmpty())
            <fieldset>
                <legend>Praegused pildid</legend>
                <div class="images">
                    @foreach ($product->images as $image)
                        <label class="check">
                            <img src="{{ $image->url() }}" alt="Pilt {{ $loop->iteration }}">
                            <input type="checkbox" name="remove_images[]" value="{{ $image->id }}"> Kustuta
                        </label>
                    @endforeach
                </div>
            </fieldset>
        @endif

        <label for="images">Lisa pilte</label>
        <input id="images" name="images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple>
        <p class="hint">JPG, PNG või WebP, kuni 4 MB pilt.</p>
        @error('images') <p class="error">{{ $message }}</p> @enderror
        @error('images.*') <p class="error">{{ $message }}</p> @enderror

        <button>Salvesta</button>
    </form>
@endsection
