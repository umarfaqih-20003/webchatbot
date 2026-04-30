<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

try {
    $user = User::where('email', 'admin@admin.com')->first();
    if ($user) {
        $user->password = Hash::make('password');
        $user->status = 'approved';
        $user->role = 'admin';
        $user->save();
        echo "SUCCESS: Admin password reset to 'password'.\n";
    } else {
        User::create([
            'name' => 'Admin Bot',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'approved',
            'password_reset_approved' => true
        ]);
        echo "SUCCESS: Admin user created with password 'password'.\n";
    }
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
