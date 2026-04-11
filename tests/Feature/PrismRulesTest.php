<?php

use Fr3on\Prism\Rules\DeadCastRule;
use Fr3on\Prism\Rules\MissingFillableRule;
use Fr3on\Prism\Rules\UnguardedModelRule;
use Fr3on\Prism\SchemaReader;
use Illuminate\Database\Eloquent\Model;

// Fake model for testing
class PrismTestModel extends Model
{
    protected $table = 'test_table';

    protected $guarded = [];
}

it('detects dead casts in Prism', function () {
    $model = new PrismTestModel;
    $model->mergeCasts(['non_existent' => 'string']);

    $schema = Mockery::mock(SchemaReader::class);
    $schema->shouldReceive('hasColumn')->with($model, 'non_existent')->andReturn(false);

    $rule = new DeadCastRule($schema);
    $results = $rule->check($model);

    expect($results)->toHaveCount(1);
    expect($results[0]->message)->toContain('declared but column does not exist');
});

it('detects unguarded models', function () {
    class UnguardedModel extends Model
    {
        protected $guarded = [];
    }

    $rule = new UnguardedModelRule;
    $results = $rule->check(new UnguardedModel);

    expect($results)->toHaveCount(1);
    expect($results[0]->severity)->toBe('error');
    expect($results[0]->message)->toContain('unguarded');
});

it('detects missing fillable fields from DB', function () {
    $model = new PrismTestModel;
    $model->fillable(['name']);

    $schema = Mockery::mock(SchemaReader::class);
    $schema->shouldReceive('getColumns')->andReturn([
        ['name' => 'name'],
        ['name' => 'email'],
        ['name' => 'password'],
    ]);

    $rule = new MissingFillableRule($schema);
    $results = $rule->check($model);

    // Should flag email and password as missing from fillable
    expect(count($results))->toBeGreaterThan(0);
    expect($results[0]->message)->toContain('not in $fillable');
});
