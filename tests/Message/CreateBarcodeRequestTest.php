<?php

declare(strict_types=1);

use Omniship\Common\Exception\InvalidRequestException;
use Omniship\Horoz\Message\CreateBarcodeRequest;

use function Omniship\Horoz\Tests\createMockHttpClient;
use function Omniship\Horoz\Tests\createMockRequestFactory;
use function Omniship\Horoz\Tests\createMockStreamFactory;

function createHorozBarcodeRequest(array $params = []): CreateBarcodeRequest
{
    $request = new CreateBarcodeRequest(
        createMockHttpClient(),
        createMockRequestFactory(),
        createMockStreamFactory(),
    );

    $defaults = [
        'processKey' => 'test-key-123',
        'requestNumber' => 'TEST-001',
        'partNumber' => 1,
        'quantity' => 6,
        'desi' => 60.0,
        'weightInKg' => 10.0,
        'testMode' => true,
    ];

    return $request->initialize(array_merge($defaults, $params));
}

it('builds correct createBarcode request data', function () {
    $request = createHorozBarcodeRequest();
    $data = $request->getData();

    expect($data['requestNumber'])->toBe('TEST-001')
        ->and($data['partNumber'])->toBe(1)
        ->and($data['quantity'])->toBe(6)
        ->and($data['desi'])->toBe(60.0)
        ->and($data['weightInKg'])->toBe(10.0);
});

it('throws exception when processKey is missing', function () {
    $request = createHorozBarcodeRequest(['processKey' => '']);
    $request->getData();
})->throws(InvalidRequestException::class);

it('throws exception when requestNumber is missing', function () {
    $request = createHorozBarcodeRequest(['requestNumber' => '']);
    $request->getData();
})->throws(InvalidRequestException::class);

it('uses default values for optional parameters', function () {
    $request = new CreateBarcodeRequest(
        createMockHttpClient(),
        createMockRequestFactory(),
        createMockStreamFactory(),
    );
    $request->initialize([
        'processKey' => 'test-key-123',
        'requestNumber' => 'TEST-001',
    ]);
    $data = $request->getData();

    expect($data['partNumber'])->toBe(1)
        ->and($data['quantity'])->toBe(1)
        ->and($data['desi'])->toBe(0.0)
        ->and($data['weightInKg'])->toBe(0.0);
});

it('allows partNumber 0 for quantity update', function () {
    $request = createHorozBarcodeRequest([
        'partNumber' => 0,
        'quantity' => 10,
    ]);
    $data = $request->getData();

    expect($data['partNumber'])->toBe(0)
        ->and($data['quantity'])->toBe(10);
});
