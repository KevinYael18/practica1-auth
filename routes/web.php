<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


// Rutas públicas
Route::get('/', function () {
    return view('welcome');
});

// Ruta de destino móvil
Route::get('/movil', function () {
    return view('movil');
})->name('movil');

// Ruta protegida por rol admin
Route::get('/admin/panel', function () {
    return response('Bienvenido al panel de administrador');
})->middleware(['auth', 'verificar.rol:admin'])->name('admin.panel');

// 3 rutas con SoloCelular
Route::middleware('solo.celular')->group(function () {
    Route::get('/tienda', function () {
        return response('Bienvenido a la tienda');
    })->name('tienda');

    Route::get('/catalogo', function () {
        return response('Catálogo de productos');
    })->name('catalogo');

    Route::get('/ofertas', function () {
        return response('Ofertas del día');
    })->name('ofertas');
});

// Rutas de autenticación y dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/perfil', function () {
        return view('perfil', ['user' => auth()->user()]);
    })->name('perfil');
});

require __DIR__.'/auth.php';

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Ruta protegida de perfil
Route::middleware('auth')->group(function () {
    Route::get('/perfil', function () {
        return view('perfil', ['user' => auth()->user()]);
    })->name('perfil');
});

require __DIR__.'/auth.php';
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
