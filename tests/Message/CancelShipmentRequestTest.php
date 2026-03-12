<?php

declare(strict_types=1);

use Omniship\Common\Exception\InvalidRequestException;
use Omniship\Horoz\Message\CancelShipmentRequest;

use function Omniship\Horoz\Tests\createMockHttpClient;
use function Omniship\Horoz\Tests\createMockRequestFactory;
use function Omniship\Horoz\Tests\createMockStreamFactory;

function createHorozCancelRequest(array $params = []): CancelShipmentRequest
{
    $request = new CancelShipmentRequest(
        createMockHttpClient(),
        createMockRequestFactory(),
        createMockStreamFactory(),
    );

    $defaults = [
        'processKey' => 'test-key-123',
        'requestNumber' => 'TEST-001',
        'testMode' => true,
    ];

    return $request->initialize(array_merge($defaults, $params));
}

it('builds correct cancel request data', function () {
    $request = createHorozCancelRequest();
    $data = $request->getData();

    expect($data['requestNumber'])->toBe('TEST-001');
});

it('throws exception when processKey is missing', function () {
    $request = createHorozCancelRequest(['processKey' => '']);
    $request->getData();
})->throws(InvalidRequestException::class);

it('throws exception when requestNumber is missing', function () {
    $request = createHorozCancelRequest(['requestNumber' => '']);
    $request->getData();
})->throws(InvalidRequestException::class);
