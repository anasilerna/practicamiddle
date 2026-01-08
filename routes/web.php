<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckAge;

Route::get('/', function () {
    return '
        <h1>Ejemplo de Middleware en Laravel</h1>
        <p>Prueba el middleware de verificación de edad:</p>
        <ul>
            <li><a href="/adultos?age=20">Acceder con 20 años (permitido)</a></li>
            <li><a href="/adultos?age=15">Acceder con 15 años (denegado)</a></li>
            <li><a href="/adultos">Acceder sin edad (denegado)</a></li>
        </ul>
    ';
});

Route::get('/adultos', function () {
    return '¡Bienvenido! Tienes acceso porque eres mayor de 18 años.';
})->middleware(CheckAge::class);