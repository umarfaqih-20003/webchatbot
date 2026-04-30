<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

$email = 'admin@telkomsel.ac.id';
$password = 'password';

$user = DB::table('users')->where('email', $email)->first();

if ($user) {
    DB::table('users')->where('email', $email)->update([
        'password' => Hash::make($password),
        'role' => 'admin',
        'status' => 'approved'
    ]);
    echo "Password updated for $email using DB table (bypassing model casts).\n";
} else {
    DB::table('users')->insert([
        'name' => 'Admin Bot',
        'email' => $email,
        'password' => Hash::make($password),
        'role' => 'admin',
        'status' => 'approved',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    echo "Admin user created for $email using DB table.\n";
}
