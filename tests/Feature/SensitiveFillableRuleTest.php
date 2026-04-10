<?php

use Fr3on\Prism\Rules\SensitiveFillableRule;
use Illuminate\Database\Eloquent\Model;

class DummyUserWithPassword extends Model
{
    protected $fillable = ['password', 'email'];
}

class DummyCleanUser extends Model
{
    protected $fillable = ['password', 'email'];
    protected $hidden = ['password'];
}

beforeEach(function () {
    config()->set('prism.sensitive_field_patterns', ['password']);
});

test('sensitive field in fillable but not hidden returns error', function () {
    $rule = new SensitiveFillableRule();
    $results = $rule->check(new DummyUserWithPassword());

    expect($results)->toHaveCount(1)
        ->and($results[0]->severity)->toBe('error')
        ->and($results[0]->message)->toContain('potential data leak');
});

test('sensitive field in fillable and hidden returns ok', function () {
    $rule = new SensitiveFillableRule();
    $results = $rule->check(new DummyCleanUser());

    expect($results)->toHaveCount(1)
        ->and($results[0]->severity)->toBe('ok')
        ->and($results[0]->message)->toContain('no sensitive fields exposed');
});
