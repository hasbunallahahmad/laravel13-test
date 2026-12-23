<?php

declare(strict_types=1);

use App\Data\Settings\SettingData;
use App\Http\Requests\Admin\Settings\UpdateSettingRequest;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Validator;

function makeUpdateSettingRequest(
    array $data = [],
    string $group = 'general',
    string $key = 'site_name',
    string $type = 'string',
    mixed $initialValue = 'Website Arpus',
    bool $isPublic = true,
): UpdateSettingRequest {
    Setting::factory()->create([
        'group' => $group,
        'key' => $key,
        'type' => $type,
        'value' => $initialValue,
        'is_public' => $isPublic,
    ]);

    $request = UpdateSettingRequest::create(
        "/admin/settings/{$group}/{$key}",
        'PUT',
        $data,
    );

    $route = new Route(
        ['PUT'],
        '/admin/settings/{group}/{key}',
        fn () => null,
    );

    $route->bind($request);
    $route->setParameter('group', $group);
    $route->setParameter('key', $key);

    $request->setRouteResolver(fn () => $route);
    $request->setContainer(app());

    return $request;
}

function makeUpdateSettingValidator(
    array $data,
    string $group = 'general',
    string $key = 'site_name',
    string $type = 'string',
    mixed $initialValue = 'Website Arpus',
    bool $isPublic = true,
) {
    $request = makeUpdateSettingRequest(
        $data,
        $group,
        $key,
        $type,
        $initialValue,
        $isPublic,
    );

    return Validator::make(
        $request->all(),
        $request->rules(),
    );
}

test('it validates a valid string setting value', function () {
    $validator = makeUpdateSettingValidator([
        'value' => 'Website Arpus',
    ]);

    expect($validator->passes())->toBeTrue();
});

test('it rejects a non string setting value', function () {
    $validator = makeUpdateSettingValidator([
        'value' => 123,
    ]);

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->has('value'))->toBeTrue();
});

test('it validates a valid integer setting value', function () {
    $validator = makeUpdateSettingValidator(
        ['value' => 20],
        type: 'integer',
        initialValue: 10,
    );

    expect($validator->passes())->toBeTrue();
});

test('it validates a numeric string integer setting value', function () {
    $validator = makeUpdateSettingValidator(
        ['value' => '20'],
        type: 'integer',
        initialValue: 10,
    );

    expect($validator->passes())->toBeTrue();
});

test('it rejects an invalid integer setting value', function () {
    $validator = makeUpdateSettingValidator(
        ['value' => 'invalid-number'],
        type: 'integer',
        initialValue: 10,
    );

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->has('value'))->toBeTrue();
});

test('it validates a valid boolean setting value', function () {
    $validator = makeUpdateSettingValidator(
        ['value' => true],
        type: 'boolean',
        initialValue: false,
    );

    expect($validator->passes())->toBeTrue();
});

test('it validates boolean string representations', function () {
    // Buat setting hanya satu kali.
    $request = makeUpdateSettingRequest(
        ['value' => '1'],
        group: 'general',
        key: 'maintenance_mode',
        type: 'boolean',
        initialValue: false,
    );

    // Ambil rules dari setting yang sudah dibuat.
    $rules = $request->rules();

    // Uji beberapa representasi tanpa membuat setting baru.
    foreach (['1', '0', 'true', 'false'] as $value) {
        $validator = Validator::make(
            ['value' => $value],
            $rules,
        );

        expect($validator->passes())
            ->toBeTrue("Nilai boolean '{$value}' seharusnya valid.");
    }
});

test('it rejects an invalid boolean setting value', function () {
    $validator = makeUpdateSettingValidator(
        ['value' => 'invalid-boolean'],
        type: 'boolean',
        initialValue: false,
    );

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->has('value'))->toBeTrue();
});

test('it validates a valid json setting value', function () {
    $validator = makeUpdateSettingValidator(
        ['value' => '{"theme":"dark"}'],
        type: 'json',
        initialValue: ['theme' => 'light'],
    );

    expect($validator->passes())->toBeTrue();
});

test('it rejects an invalid json setting value', function () {
    $validator = makeUpdateSettingValidator(
        ['value' => '{"theme":"dark"'],
        type: 'json',
        initialValue: ['theme' => 'light'],
    );

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->has('value'))->toBeTrue();
});

test('it allows null value for a nullable setting', function () {
    $validator = makeUpdateSettingValidator([
        'value' => null,
    ]);

    expect($validator->passes())->toBeTrue();
});

test('it validates null type settings', function () {
    $validator = makeUpdateSettingValidator(
        ['value' => null],
        type: 'null',
        initialValue: null,
    );

    expect($validator->passes())->toBeTrue();
});

test('it rejects non null value for null type settings', function () {
    $validator = makeUpdateSettingValidator(
        ['value' => 'unexpected'],
        type: 'null',
        initialValue: null,
    );

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->has('value'))->toBeTrue();
});

test('it can transform validated request data into setting data', function () {
    $request = makeUpdateSettingRequest([
        'value' => 'Website Arpus',
    ]);

    $validator = Validator::make(
        $request->all(),
        $request->rules(),
    );

    expect($validator->passes())->toBeTrue();

    $request->setValidator($validator);

    $data = $request->toData();

    expect($data)
        ->toBeInstanceOf(SettingData::class)
        ->and($data->group)->toBe('general')
        ->and($data->key)->toBe('site_name')
        ->and($data->value)->toBe('Website Arpus')
        ->and($data->type)->toBe('string')
        ->and($data->isPublic)->toBeTrue();
});

test('it uses trusted route parameters instead of payload parameters', function () {
    $request = makeUpdateSettingRequest([
        'value' => 'Website Arpus Kota Semarang',
        'group' => 'malicious-group',
        'key' => 'malicious-key',
        'type' => 'boolean',
        'is_public' => false,
    ]);

    $validator = Validator::make(
        $request->all(),
        $request->rules(),
    );

    expect($validator->passes())->toBeTrue();

    $request->setValidator($validator);

    $data = $request->toData();

    expect($data->group)->toBe('general')
        ->and($data->key)->toBe('site_name')
        ->and($data->type)->toBe('string')
        ->and($data->isPublic)->toBeTrue();
});

test('it preserves boolean values when transforming to setting data', function () {
    $request = makeUpdateSettingRequest(
        ['value' => true],
        'system',
        'maintenance_mode',
        'boolean',
        false,
        false,
    );

    $validator = Validator::make(
        $request->all(),
        $request->rules(),
    );

    expect($validator->passes())->toBeTrue();

    $request->setValidator($validator);

    $data = $request->toData();

    expect($data->group)->toBe('system')
        ->and($data->key)->toBe('maintenance_mode')
        ->and($data->value)->toBeTrue()
        ->and($data->type)->toBe('boolean')
        ->and($data->isPublic)->toBeFalse();
});

test('it transforms valid json strings into arrays in setting data', function () {
    $json = '{"theme":"dark","layout":"modern"}';

    $request = makeUpdateSettingRequest(
        ['value' => $json],
        'general',
        'theme_config',
        'json',
        ['theme' => 'light'],
    );

    $validator = Validator::make(
        $request->all(),
        $request->rules(),
    );

    expect($validator->passes())->toBeTrue();

    $request->setValidator($validator);

    $data = $request->toData();

    expect($data->value)->toBe([
        'theme' => 'dark',
        'layout' => 'modern',
    ])->and($data->type)->toBe('json');
});

test('user cannot update a setting that is not registered', function () {
    $user = User::factory()->create();

    $user->givePermissionTo('settings.update');

    $response = $this
        ->actingAs($user)
        ->put('/admin/settings/footer/unknown_key', [
            'value' => 'Unexpected value',
        ]);

    $response->assertNotFound();

    $this->assertDatabaseMissing('settings', [
        'group' => 'footer',
        'key' => 'unknown_key',
    ]);
});
