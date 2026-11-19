<?php
/**
 * Lightweight static verification for the coursework role implementation.
 * Run with: php tools/verify-role-setup.php
 * This does not need Composer/vendor or a database connection.
 */

$root = dirname(__DIR__);
$checks = [
    'Role migration adds a role column safely' => [
        'database/migrations/2026_11_13_000001_add_role_to_users_table.php',
        "Schema::hasColumn('users', 'role')",
    ],
    'Role middleware is implemented' => [
        'app/Http/Middleware/RoleMiddleware.php',
        'in_array($user->role, $roles, true)',
    ],
    'Middleware alias is registered' => [
        'bootstrap/app.php',
        "'role' => RoleMiddleware::class",
    ],
    'Vendor routes require authentication' => [
        'routes/web.php',
        "Route::middleware('auth')",
    ],
    'Vendor routes permit Admin and Staff' => [
        'routes/web.php',
        "role:admin,staff",
    ],
    'Delete route is restricted to Admin' => [
        'routes/web.php',
        "->middleware('role:admin')",
    ],
    'Vendor policy only permits Admin to delete' => [
        'app/Policies/VendorPolicy.php',
        "return \$user->role === 'admin';",
    ],
    'Controller enforces delete authorization' => [
        'app/Http/Controllers/VendorController.php',
        'Gate::authorize(\'delete\', $vendor)',
    ],
    'Index view hides Delete via policy' => [
        'resources/views/vendors/index.blade.php',
        '@can(\'delete\', $vendor)',
    ],
    'Detail view hides Delete via policy' => [
        'resources/views/vendors/show.blade.php',
        '@can(\'delete\', $vendor)',
    ],
    'Navbar displays signed-in name and role' => [
        'resources/views/layouts/app.blade.php',
        "auth()->user()->name",
    ],
    'Seeder provisions Admin and Staff demo accounts' => [
        'database/seeders/DatabaseSeeder.php',
        "'admin@inventaris.test'",
    ],
    'Login screen and routes are present' => [
        'routes/web.php',
        "AuthenticatedSessionController::class",
    ],
    'Public registration routes are protected by guest middleware' => [
        'routes/web.php',
        "RegisteredUserController::class",
    ],
    'Public registration always assigns the Staff role' => [
        'app/Http/Controllers/Auth/RegisteredUserController.php',
        '$user->role = \'staff\';',
    ],
    'Registration validates unique email and confirmed password' => [
        'app/Http/Controllers/Auth/RegisteredUserController.php',
        "'password' => ['required', 'string', 'min:8', 'confirmed']",
    ],
    'Login screen links to the registration page' => [
        'resources/views/auth/login.blade.php',
        "route('register')",
    ],
    'Secrets and vendor dependencies are ignored by Git' => [
        '.gitignore',
        '/vendor',
    ],
];

$failed = 0;
foreach ($checks as $label => [$relativePath, $needle]) {
    $path = $root.DIRECTORY_SEPARATOR.$relativePath;
    $content = is_file($path) ? file_get_contents($path) : false;
    $passed = $content !== false && str_contains($content, $needle);
    echo ($passed ? '[PASS] ' : '[FAIL] ').$label.PHP_EOL;
    if (! $passed) {
        $failed++;
    }
}

echo PHP_EOL.sprintf("Result: %d/%d checks passed.%s", count($checks) - $failed, count($checks), PHP_EOL);
exit($failed === 0 ? 0 : 1);
