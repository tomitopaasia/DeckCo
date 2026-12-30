@if ($image)
    <img src="{{ $image->url() }}" @if ($srcset = $image->srcset()) srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif alt="{{ $alt }}" width="800" height="1000" @if ($eager ?? false) fetchpriority="high" @else loading="lazy" @endif>
@else
    <span class="no-image"></span>
@endif
