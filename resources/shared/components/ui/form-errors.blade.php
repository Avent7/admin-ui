{{-- Erros de validação ($errors). --}}
@if ($errors->any())
    <x-ui.alert tone="danger">
        @foreach ($errors->all() as $error)
            {{ $error }}<br>
        @endforeach
    </x-ui.alert>
@endif
