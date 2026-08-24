<?php

declare(strict_types=1);

use Morphling\ThreeD\Tests\Support\TestCase;

/**
 * Helps static analysis understand Pest's `$this` binding.
 *
 * @var TestCase $this
 */
beforeEach(function () {
    $this->cleanModules();
});

it('generated index.blade.php contains cursor://file/ openCodeEditor script', function () {
    $module = 'Transaction';

    $this->artisan('3d:make-view', [
        'name' => 'index',
        'module' => $module,
    ])->assertExitCode(0);

    $viewPath = $this->app->basePath("modules/{$module}/Delivery/Views/index.blade.php");
    expect($viewPath)->toBeFile();

    $content = file_get_contents($viewPath);
    expect($content)->toContain('cursor://file/');
});
