<?php

declare(strict_types=1);

use Omniship\Horoz\Message\CreateShipmentRequest;
use Omniship\Horoz\Message\CreateShipmentResponse;

use function Omniship\Horoz\Tests\createMockHttpClient;
use function Omniship\Horoz\Tests\createMockRequestFactory;
use function Omniship\Horoz\Tests\createMockStreamFactory;

function createHorozShipmentResponseWith(array $data): CreateShipmentResponse
{
    $request = new CreateShipmentRequest(
        createMockHttpClient(),
        createMockRequestFactory(),
        createMockStreamFactory(),
    );

    return new CreateShipmentResponse($request, $data);
}

it('parses successful createShipping response', function () {
    $response = createHorozShipmentResponseWith([
        'responseCode' => 'STA-100',
        'responseMessage' => 'ISLEM BASARILI',
    ]);

    expect($response->isSuccessful())->toBeTrue()
        ->and($response->getCode())->toBe('STA-100')
        ->and($response->getMessage())->toBe('ISLEM BASARILI');
});

it('parses error createShipping response', function () {
    $response = createHorozShipmentResponseWith([
        'responseCode' => 'ERR-102',
        'responseMessage' => 'Bir ya da daha fazla gecersiz alan bulunmaktadir.',
    ]);

    expect($response->isSuccessful())->toBeFalse()
        ->and($response->getCode())->toBe('ERR-102')
        ->and($response->getMessage())->toBe('Bir ya da daha fazla gecersiz alan bulunmaktadir.');
});

it('parses partial success response (STA-200)', function () {
    $response = createHorozShipmentResponseWith([
        'responseCode' => 'STA-200',
        'responseMessage' => 'Kayit sisteme alinmis fakat sevk kaydi olusturulmamistir.',
    ]);

    expect($response->isSuccessful())->toBeFalse()
        ->and($response->getCode())->toBe('STA-200');
});

it('returns null for shipmentId, trackingNumber, barcode since they come from createBarcode', function () {
    $response = createHorozShipmentResponseWith([
        'responseCode' => 'STA-100',
        'responseMessage' => 'ISLEM BASARILI',
    ]);

    expect($response->getShipmentId())->toBeNull()
        ->and($response->getTrackingNumber())->toBeNull()
        ->and($response->getBarcode())->toBeNull();
});

it('returns null for label, charge, and currency', function () {
    $response = createHorozShipmentResponseWith([
        'responseCode' => 'STA-100',
        'responseMessage' => 'ISLEM BASARILI',
    ]);

    expect($response->getLabel())->toBeNull()
        ->and($response->getTotalCharge())->toBeNull()
        ->and($response->getCurrency())->toBeNull();
});

it('returns raw data', function () {
    $data = ['responseCode' => 'STA-100', 'responseMessage' => 'ISLEM BASARILI'];
    $response = createHorozShipmentResponseWith($data);

    expect($response->getData())->toBe($data);
});

it('handles internal error response (ERR-100)', function () {
    $response = createHorozShipmentResponseWith([
        'responseCode' => 'ERR-100',
        'responseMessage' => 'Islemin yurutulmesi sirasinda bir ic hata olustu.',
    ]);

    expect($response->isSuccessful())->toBeFalse()
        ->and($response->getCode())->toBe('ERR-100');
});
