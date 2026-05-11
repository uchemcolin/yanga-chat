<?php

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;

// API broadcast routes (these don't need CSRF)
Broadcast::routes(['middleware' => ['auth:sanctum']]);