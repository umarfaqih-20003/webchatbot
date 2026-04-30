<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$users = User::all();
foreach ($users as $user) {
    echo "ID: {$user->id}, Email: {$user->email}, Role: {$user->role}, Status: {$user->status}\n";
    echo "Password Hash: {$user->password}\n";
    $isBcrypt = password_get_info($user->password)['algoName'] === 'bcrypt' || Hash::info($user->password)['driver'] === 'bcrypt';
    echo "Is Bcrypt: " . ($isBcrypt ? 'Yes' : 'No') . "\n";
    echo "--------------------\n";
}
