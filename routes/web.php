<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocenteController;

Route::get('/', function () {
    return 'Hola Amigos.';
    //return view('welcome');
});

Route::get('/bienvenidos', function() {

return 'Hola!';

});

Route::get('/ejemplo', function() {

return view('ejemplo.prueba');


});

Route::get('/', function () {
    return redirect()->route('docentes.index');
});

Route::resource('docentes', DocenteController::class);
