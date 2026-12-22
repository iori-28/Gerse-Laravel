@props(['game'])

{{-- Final price, plus the promo pill and the original price when there is a discount --}}
<span {{ $attributes->merge(['class' => 'inline-flex flex-wrap items-center gap-x-1.5 gap-y-1']) }}>
    @if ($game->discount_percent > 0)
        <span class="badge bg-orange-50 font-semibold text-orange-700 ring-orange-200">-{{ $game->discount_percent }}%</span>
        <s class="text-sm font-normal text-slate-500"><span class="sr-only">Original price </span>{{ $game->price_label }}</s>
    @endif
    <span @class(['font-medium', 'text-emerald-700' => $game->final_price === 0])>{{ $game->final_price_label }}</span>
</span>
