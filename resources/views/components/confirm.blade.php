<form {{ $attributes->merge(['method' => 'POST', 'onsubmit' => "return confirm('".$pesan."')"]) }}>
    @csrf
    @isset($method) @method($method) @endisset
    {{ $slot }}
</form>
