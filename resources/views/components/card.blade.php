@props(['highlight' => false])
@vite('resources/js/app.js')
@vite('resources/css/app.css')
<div @class(['highlight' => $highlight, 'card flex justify-between items-center'])>
    <div>
        {{$slot}}
    </div>
    <a {{ $attributes }} class="btn">Ver Detalhes</a>
</div>
