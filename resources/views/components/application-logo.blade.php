{{-- IconMed wordmark, replacing the stock Laravel mark. The source asset is
     1408x736 (~1.9:1), so callers drive height and leave width auto rather
     than forcing a square, which would distort it. --}}
<img src="{{ asset('images/logo.png') }}"
     alt="{{ config('app.name', 'IconMed Supplies') }}"
     {{ $attributes->merge(['class' => 'app-logo']) }}>
