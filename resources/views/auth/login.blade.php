<x-layout>

  

<div class="max-h-screen bg-white dark:bg-slate-900 flex items-center justify-center p-4">
  <div class="max-w-md w-full bg-slate-100 dark:bg-slate-800 rounded-xl shadow-lg p-8">
    <img class="flex justify-center mx-auto w-9 h-9" 
         src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=red&shade=500" 
         alt="logo">
    
     
    <form action="{{route('Login')}}" method="POST" class="space-y-6">
      @csrf
      <div>
        <label class="block text-sm font-medium text-slate-800 dark:text-slate-200 mb-1">Email</label>
        <input 
          type="email" 
          name="email"
          class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-red-600 focus:border-red-600 outline-none transition-all bg-white  "
          placeholder="seu@email.com"
          value="{{old('email')}}"
          required
        />
      </div>

      <div>
        <label class="block text-sm font-medium text-slate-800 dark:text-slate-200 mb-1">Password</label>
        <input 
          type="password" 
          name="password"
          class="w-full px-4 py-2 border border-slate-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-red-600 focus:border-red-600 outline-none transition-all bg-white "
          placeholder="••••••••"
          required
        />
      </div>

      <div class="flex items-center justify-between">
        <label class="flex items-center">
          <input type="checkbox" class="rounded border-slate-300 dark:border-slate-600 text-red-600 focus:ring-blue-600 dark:focus:ring-blue-400"/>
          <span class="ml-2 text-sm text-slate-700 dark:text-slate-300">Manter Conectado</span>
        </label>
        <a href="#" class="text-sm text-blue-600 hover:text-red-500 dark:text-blue-400 dark:hover:text-red-400">Esqueci a senha?</a>
      </div>

      <button class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-2.5 rounded-lg transition-colors">
        Sign In
      </button>
    </form>

    <div class="mt-6 text-center text-sm text-slate-700 dark:text-slate-300">
      Don't have an account? 
      <a href="{{route('auth.register')}}" class="text-blue-600 hover:text-red-500 dark:text-blue-400 dark:hover:text-red-400 font-medium">Sign up</a>
    </div>
  </div>
</div>

@if($errors->any())
<ul class="px-4.py-2 bg-red-100">
@foreach($errors->all() as $error)
<li class="my-2 text-red-500" >{{$error}}</li>
  
@endforeach
</ul>
  @endif
</x-layout>
