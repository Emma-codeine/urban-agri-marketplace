{{-- resources/views/components/product-card.blade.php --}}
{{-- Usage: @include('components.product-card', ['product' => $product]) --}}

<article class="product-card" data-reveal data-delay="{{ $delay ?? 1 }}">
    <div class="product-card__media">
        <img
            src="{{ $product['image'] }}"
            alt="{{ $product['name'] }}"
            loading="lazy"
            width="400"
            height="300"
        >
        {{-- Freshness badge --}}
        @if (!empty($product['badge']))
        <span class="product-card__badge product-card__badge--{{ Str::slug($product['badge']) }}">
            {{ $product['badge'] }}
        </span>
        @endif

        {{-- Traceability tag --}}
        <div class="product-card__trace">
            <span class="trace-pulse" aria-hidden="true"></span>
            Traceable
        </div>
    </div>

    <div class="product-card__body">
        <div class="product-card__meta">
            <span class="product-card__category">{{ $product['category'] }}</span>
            <span class="product-card__location">
                <svg width="11" height="14" viewBox="0 0 11 14" fill="none" aria-hidden="true">
                    <path d="M5.5 0C2.467 0 0 2.467 0 5.5c0 4.125 5.5 8.5 5.5 8.5S11 9.625 11 5.5C11 2.467 8.533 0 5.5 0zm0 7.5a2 2 0 110-4 2 2 0 010 4z" fill="currentColor"/>
                </svg>
                {{ $product['origin'] }}
            </span>
        </div>

        <h3 class="product-card__name">{{ $product['name'] }}</h3>

        <div class="product-card__seller">
            <img
                src="{{ $product['seller_avatar'] }}"
                alt="Photo of {{ $product['seller'] }}"
                class="product-card__avatar"
                loading="lazy"
            >
            <span>by <strong>{{ $product['seller'] }}</strong></span>
        </div>

        <div class="product-card__footer">
            <div class="product-card__price">
                <span class="price-currency">TZS</span>
                <span class="price-amount">{{ number_format($product['price']) }}</span>
                <span class="price-unit">/ {{ $product['unit'] }}</span>
            </div>
            <button class="btn btn-sm btn-primary product-card__order" aria-label="Order {{ $product['name'] }}">
                Order
            </button>
        </div>
    </div>
</article>
