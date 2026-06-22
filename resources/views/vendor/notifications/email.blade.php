<x-mail::message>
{{-- Forzamos la eliminación visual del header mediante CSS --}}
<style>
    /* Oculta por completo la estructura del logo de Laravel */
    .header, 
    td.header, 
    table.header, 
    header,
    [class="header"] {
        display: none !important;
        visibility: hidden !important;
        opacity: 0 !important;
        padding: 0 !important;
        height: 0 !important;
        line-height: 0 !important;
    }

    /* Estilo del botón personalizado */
    .button-primary {
        background-color: #77513A !important;
        border-top: 10px solid #77513A !important;
        border-right: 18px solid #77513A !important;
        border-bottom: 10px solid #77513A !important;
        border-left: 18px solid #77513A !important;
    }
</style>

{{-- Greeting --}}
@if (! empty($greeting))
# {{ $greeting }}
@else
@if ($level === 'error')
# @lang('Whoops!')
@else
# @lang('Hello!')
@endif
@endif

{{-- Intro Lines --}}
@foreach ($introLines as $line)
{{ $line }}

@endforeach

{{-- Action Button --}}
@isset($actionText)
<?php
    $color = match ($level) {
        'success', 'error' => $level,
        default => 'primary',
    };
?>
<x-mail::button :url="$actionUrl" :color="$color">
{{ $actionText }}
</x-mail::button>
@endisset

{{-- Outro Lines --}}
@foreach ($outroLines as $line)
{{ $line }}

@endforeach

{{-- Salutation --}}
@if (! empty($salutation))
{{ $salutation }}
@else
@lang('Regards,')<br>
{{ config('app.name') }}
@endif

{{-- Subcopy --}}
@isset($actionText)
<x-slot:subcopy>
Si tienes problemas para hacer clic en el botón "{{ $actionText }}", copia y pega la siguiente URL en tu navegador web:
<span class="break-all">[{{ $displayableActionUrl }}]({{ $actionUrl }})</span>
</x-slot:subcopy>
@endisset
</x-mail::message>