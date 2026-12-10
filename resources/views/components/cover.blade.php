@props(['roast' => 'light'])
<div {{ $attributes->class(['cover', 'cover--'.$roast]) }} aria-hidden="true">
    @include('partials.bean')
</div>
