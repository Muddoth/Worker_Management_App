<!--reseting the nav to be considered inactive everytime-->
@props(['active'=> false])

@php
$default = 'rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white';
$activestyle = '!bg-gray-950/50 !text-white';

$styling = $active ? "$default $activestyle" : "$default";

@endphp

<a {{  $attributes->merge(['class' => $styling])  }} > {{ $slot }}</a>
