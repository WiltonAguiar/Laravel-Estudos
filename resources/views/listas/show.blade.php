<x-layout>
<h2>{{$lista->name}}</h2>

<div class="bg-gray-200 p-4 rounded">
<p><strong>Skill Level: </strong> {{$lista->skill}}</strong></p>
<p><strong>Sobre mim:</strong></p>
<p>{{$lista ->bio}}</p>
</div>

  {{-- local info --}}
  <div class="border-2 border-dashed bg-white px-4 pb-4 my-4 rounded">
    <h3>Informações sobre o Local</h3>
    <p><strong>Nome do Local:</strong> {{ $lista->local->name }}</p>
    <p><strong>Localização:</strong> {{ $lista->local->location }}</p>
    <p><strong>Sobre o Local:</strong></p>
    <p>{{ $lista->local->description }}</p>

    <div class="pt-4 pr-4 flex justify-content-start">
      <form action = "{{route('lista.destroy', $lista->id)}}" method="POST">
        @csrf
        @method('DELETE')
  <button type="submit"
    class="focus:outline-none text-white bg-red-700 
    hover:bg-red-800 
    focus:ring-4 
    focus:ring-red-300 
    font-medium rounded-lg 
    text-sm px-5 py-2.5
     me-2 
     mb-2 
     dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900">
    Delete
  </button>
</div>
  </div>
</x-layout>