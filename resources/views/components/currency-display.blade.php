<span {{ $attributes }}>
    {{ $currency['symbol'] }} {{ number_format($amount * $currency['rate'], 2) }}
</span>
