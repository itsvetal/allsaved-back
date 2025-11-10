<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//Connect all routes from modules
$modulesPath = base_path('app/Modules');
$modules = array_filter(glob($modulesPath . '/*'), 'is_dir');
foreach ($modules as $modulePath) {
    $moduleName = basename($modulePath);
    $routesFile = $modulePath . '/Routes/api.php';
    if (file_exists($routesFile)) {
        require $routesFile;
    }
}

//Route::get('/user', function (Request $request) {
//    return $request->user();
//})->middleware('auth:sanctum');
