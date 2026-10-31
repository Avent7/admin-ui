{{-- Exibe as flashes alert-success / alert-danger / alert-error / alert-warning (Session::flash). --}}
@php
    $alertTypes = [
        'alert-success' => 'success',
        'alert-danger'  => 'danger',
        'alert-error'   => 'danger',
        'alert-warning' => 'warning',
    ];
@endphp

@foreach($alertTypes as $alertKey => $alertTone)
    @if(session()->has($alertKey))
        <x-ui.alert :tone="$alertTone">{!! __(session($alertKey)) !!}</x-ui.alert>
    @endif
@endforeach
