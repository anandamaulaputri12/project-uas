<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
use App\Models\User;
User::where('email', 'adminpink@gmail.com')->update(['role' => 'admin']);
echo "Updated!";
