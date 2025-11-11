<x-layout>
<form action="{{route('lista.store')}}" method="POST">
  @csrf
  <h2>Create a New Ninja</h2>

  <!-- ninja Name -->
  <label for="name" class="text-white">Ninja Name:</label>
  <input 
    type="textarea" 
    id="name" 
    name="name" 
    value="{{ old('name') }}" 
    required
  >

  <!-- ninja Strength -->
  <label for="skill" class="text-white">Ninja Skill (0-100):</label>
  <input 
    type="area" 
    id="skill" 
    name="skill" 
    value="{{ old('skill') }}" 
    required
  >

  <!-- ninja Bio -->
  <label for="bio" class="text-white">Biography:</label>
  <textarea
    rows="5"
    id="bio" 
    name="bio" 
    required
  >{{old('bio')}}</textarea>

  <!-- select a dojo -->
  <label for="local_id" class="text-white">Local:</label>
  <select id="local_id" name="local_id" required>
    <option value="" disabled selected class="text-white">Select a dojo</option>
    @foreach($Locais as $local)

<option value="{{$local->id}}" {{ $local->id == old('local_id') ? 'selected' :
  ''}} >
  {{$local->name}} <!-- Aqui digo qual informação quero dentro -->
</option>
      @endforeach
    
  </select>
  

  <button type="submit" class="btn mt-4">Create Ninja</button>

  <!-- validation errors -->
  @if($errors->any())
<ul class="px-4.py-2 bg-red-100">
@foreach($errors->all() as $error)
<li class="my-2 text-red-500" >{{$error}}</li>
  
@endforeach
</ul>
  @endif
    

  
</form>
</x-layout>