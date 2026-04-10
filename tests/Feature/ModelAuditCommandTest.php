<?php

use Fr3on\Prism\Commands\ModelAuditCommand;
use Fr3on\Prism\ModelDiscovery;
use Fr3on\Prism\Tests\TestCase;
use Illuminate\Support\Facades\Artisan;

it('runs the model audit command', function () {
    $discovery = Mockery::mock(ModelDiscovery::class);
    $discovery->shouldReceive('discover')->andReturn([]);
    app()->instance(ModelDiscovery::class, $discovery);

    Artisan::call('model:audit');

    $output = Artisan::output();
    expect($output)->toContain('scanning 0 models');
});

it('handles ci flag in model audit command', function () {
    $discovery = Mockery::mock(ModelDiscovery::class);
    $discovery->shouldReceive('discover')->andReturn([]);
    app()->instance(ModelDiscovery::class, $discovery);

    $exitCode = Artisan::call('model:audit', ['--ci' => true]);
    expect($exitCode)->toBe(0);
});
