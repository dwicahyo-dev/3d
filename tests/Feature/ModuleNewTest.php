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

it('3d:new scaffolds all 4 layers and generates expected view content', function () {
    $module = 'Transaction';

    $this->artisan('3d:new', [
        'name' => $module,
    ])->assertExitCode(0);

    $base = $this->app->basePath("modules/{$module}");

    // Domain layer
    expect("{$base}/Domain/Entities/{$module}Entity.php")->toBeFile();
    expect("{$base}/Domain/ValueObjects/{$module}Status.php")->toBeFile();

    // Application layer
    expect("{$base}/Application/DTOs/{$module}Dto.php")->toBeFile();
    expect("{$base}/Application/UseCases/Get{$module}ListUseCase.php")->toBeFile();

    // Infrastructure layer
    expect("{$base}/Infrastructure/Models/{$module}Model.php")->toBeFile();
    expect("{$base}/Infrastructure/Repositories/Eloquent{$module}Repository.php")->toBeFile();

    // Delivery layer
    expect("{$base}/Delivery/Controllers/Web/{$module}Controller.php")->toBeFile();
    expect("{$base}/Delivery/Controllers/Api/v1/{$module}Controller.php")->toBeFile();

    $viewPath = "{$base}/Delivery/Views/index.blade.php";
    expect($viewPath)->toBeFile();

    $content = file_get_contents($viewPath);
    expect($content)->toContain('cursor://file/');
});
