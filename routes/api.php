<?php

use App\Http\Controllers\Api\Invoicecontroller;
use App\Http\Controllers\Api\Itemcontroller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::apiResource('items', Itemcontroller::class);
Route::apiResource('invoices', Invoicecontroller::class);
