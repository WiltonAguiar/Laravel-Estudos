<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lista;
use App\Models\Local;

class ListaController extends Controller
{
    
 public function index() {
      // route --> /ninjas/
      $listas = Lista::with('local')->orderBy('created_at', 'desc')->paginate(10);
      // $ninjas = Ninja::all();
     return view('listas.index', ["listas"  =>  $listas]);
    }

    public function show($id) {
 
        $lista = Lista::with('Local')->findOrFail($id);
      return view('listas.show', ["lista" => $lista]);
      // route --> /lista/{id}
      // fetch a single record & pass into show view
    }

    public function create() {
      $local = Local::all();
       return view('listas.create', ['Locais' => $local]);

    } 


     public function login() {
      
       return view('listas.login');

    } 

     public function register() {
      
       return view('listas.register');

    } 

   public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'skill' => 'required|integer|min:0|max:100',
        'bio' => 'required|string|min:20|max:1000',
        'local_id' => 'required|exists:locals,id',
    ]);


    Lista::create($validated);

    return redirect()->route('lista.index')->with('success', 'Lista Criada!');
}







    public function destroy($id) {
      // --> /ninjas/{id} (DELETE)
      $lista = Lista::findOrFail($id);
      $lista->delete();

      return redirect()->route('lista.index')->with('success', 'Lista Delatada!');
    }

    // edit() and update() for edit view and update requests
    // we won't be using these routes

    
}


