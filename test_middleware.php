<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Teknik Servis - Middleware Test ===\n\n";

// Rolleri listele
echo "📋 Roles:\n";
$roles = \App\Models\Role::all();
foreach ($roles as $role) {
    echo "  - ID: {$role->id}, Name: {$role->name}\n";
}

echo "\n";

// Kullanıcıları listele
echo "👥 Users:\n";
$users = \App\Models\User::with('role')->get();
foreach ($users as $user) {
    $roleName = $user->role ? $user->role->name : 'NO ROLE';
    echo "  - {$user->name} ({$user->email}) - Role: {$roleName}\n";
}

echo "\n";

// Her role'deki kullanıcı sayısı
echo "📊 User Count by Role:\n";
foreach ($roles as $role) {
    $count = $role->users()->count();
    echo "  - {$role->name}: {$count} users\n";
}

echo "\n";

// Admin kontrolü
$adminUser = \App\Models\User::where('email', 'admin@example.com')->first();
if ($adminUser) {
    echo "✅ Admin user found:\n";
    echo "   Name: {$adminUser->name}\n";
    echo "   Email: {$adminUser->email}\n";
    echo "   Role: {$adminUser->role->name}\n";
    echo "   Is Admin: " . ($adminUser->role->name === 'admin' ? 'YES ✓' : 'NO ✗') . "\n";
} else {
    echo "❌ Admin user not found!\n";
}

echo "\n";

// Test kullanıcısı kontrolü
$testUser = \App\Models\User::where('email', 'test@example.com')->first();
if ($testUser) {
    echo "✅ Test user found:\n";
    echo "   Name: {$testUser->name}\n";
    echo "   Email: {$testUser->email}\n";
    echo "   Role: {$testUser->role->name}\n";
    echo "   Is Admin: " . ($testUser->role->name === 'admin' ? 'YES ✓' : 'NO ✗') . "\n";
} else {
    echo "❌ Test user not found!\n";
}

echo "\n=== Test Completed ===\n";

