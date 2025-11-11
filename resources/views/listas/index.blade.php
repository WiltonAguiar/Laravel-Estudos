<x-layout>
<h2>Listas Disponíveis</h2>
<ul>
    @foreach ($listas as $lista)
        <li>
           <x-card href="{{route('lista.show', $lista->id)}}" :highlight="$lista['skill'] > 70">
           <div>
            <h3>{{$lista->name}}</h3> 
            <p>{{$lista->local->name}}</p>
           </div>
           </x-card>
        
        </li>
    @endforeach
</ul>


{{$listas->links()}}
</x-layout>