<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

$email = 'admin@admin.com';
$password = 'password';

$user = User::where('email', $email)->first();
if (!$user) {
    echo "User NOT found!\n";
    exit;
}

echo "User found: " . $user->email . "\n";
echo "Password in DB: " . $user->password . "\n";
echo "Status: " . $user->status . "\n";
echo "Role: " . $user->role . "\n";

$check = Hash::check($password, $user->password);
echo "Hash::check: " . ($check ? "TRUE" : "FALSE") . "\n";

$attempt = Auth::once(['email' => $email, 'password' => $password]);
echo "Auth::once: " . ($attempt ? "TRUE" : "FALSE") . "\n";
