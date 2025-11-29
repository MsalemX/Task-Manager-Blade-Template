<form method="{{ strtoupper($method) === 'GET' ? 'GET' : 'POST' }}" action="{{ $action }}"
    {{ $attributes->merge(['class' => 'space-y-4']) }} novalidate>
    @csrf
    @if (!in_array(strtoupper($method), ['GET', 'POST']))
        @method($method)
    @endif
    {{--
        مكوّن form: يُضيف مسافات عمودية بين الحقول بشكل افتراضي.
        استخدم عناصر الإدخال التالية داخل الـ slot:
        - <input> بعناصر Tailwind (classes) أو <x-input> إذا متوفر
        - <button> مع فئات زر واضحة
    --}}
    {{ $slot }}
</form>
