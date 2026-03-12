<?php

declare(strict_types=1);

use Omniship\Horoz\Message\CancelShipmentRequest;
use Omniship\Horoz\Message\CancelShipmentResponse;

use function Omniship\Horoz\Tests\createMockHttpClient;
use function Omniship\Horoz\Tests\createMockRequestFactory;
use function Omniship\Horoz\Tests\createMockStreamFactory;

function createHorozCancelResponseWith(array $data): CancelShipmentResponse
{
    $request = new CancelShipmentRequest(
        createMockHttpClient(),
        createMockRequestFactory(),
        createMockStreamFactory(),
    );

    return new CancelShipmentResponse($request, $data);
}

it('parses successful cancel response', function () {
    $response = createHorozCancelResponseWith([
        'responseCode' => 'STA-100',
        'responseMessage' => 'ISLEM BASARILI',
    ]);

    expect($response->isSuccessful())->toBeTrue()
        ->and($response->isCancelled())->toBeTrue()
        ->and($response->getCode())->toBe('STA-100')
        ->and($response->getMessage())->toBe('ISLEM BASARILI');
});

it('parses error cancel response', function () {
    $response = createHorozCancelResponseWith([
        'responseCode' => 'ERR-100',
        'responseMessage' => 'Islemin yurutulmesi sirasinda bir ic hata olustu.',
    ]);

    expect($response->isSuccessful())->toBeFalse()
        ->and($response->isCancelled())->toBeFalse()
        ->and($response->getCode())->toBe('ERR-100')
        ->and($response->getMessage())->toBe('Islemin yurutulmesi sirasinda bir ic hata olustu.');
});

it('handles non-array data gracefully', function () {
    $request = new CancelShipmentRequest(
        createMockHttpClient(),
        createMockRequestFactory(),
        createMockStreamFactory(),
    );
    $response = new CancelShipmentResponse($request, null);

    expect($response->isSuccessful())->toBeFalse()
        ->and($response->isCancelled())->toBeFalse()
        ->and($response->getMessage())->toBeNull()
        ->and($response->getCode())->toBeNull();
});

it('returns raw data', function () {
    $data = ['responseCode' => 'STA-100', 'responseMessage' => 'ISLEM BASARILI'];
    $response = createHorozCancelResponseWith($data);

    expect($response->getData())->toBe($data);
});
