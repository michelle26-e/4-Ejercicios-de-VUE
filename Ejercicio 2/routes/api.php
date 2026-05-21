<?php

use Illuminate\Http\Request;

Route::resource('/cruds', 'CrudsController', [
    'except' => ['edit', 'show', 'store']
]);