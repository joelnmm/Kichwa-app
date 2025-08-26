
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\CursoController;

Route::get('/', function () {
    $cursos = DB::table('cursos')->get();
    return view('inicio', ['cursos' => $cursos]);
});

Route::get('/cursos', [CursoController::class, 'index']);

