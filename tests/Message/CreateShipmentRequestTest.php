<?php

declare(strict_types=1);

use Omniship\Common\Address;
use Omniship\Common\Exception\InvalidRequestException;
use Omniship\Common\Package;
use Omniship\Horoz\Message\CreateShipmentRequest;

use function Omniship\Horoz\Tests\createMockHttpClient;
use function Omniship\Horoz\Tests\createMockRequestFactory;
use function Omniship\Horoz\Tests\createMockStreamFactory;

function createHorozShipmentRequest(array $params = []): CreateShipmentRequest
{
    $request = new CreateShipmentRequest(
        createMockHttpClient(),
        createMockRequestFactory(),
        createMockStreamFactory(),
    );

    $defaults = [
        'processKey' => 'test-key-123',
        'senderCode' => 12345,
        'requestNumber' => 'TEST-001',
        'testMode' => true,
        'shipTo' => new Address(
            name: 'Emrah Aykat',
            street1: 'Kustepe Mah. Mecidiyekoy Yolu Cad.',
            city: 'Istanbul',
            district: 'Sisli',
            state: '34',
            phone: '05551234567',
            email: 'emrah@example.com',
        ),
    ];

    return $request->initialize(array_merge($defaults, $params));
}

it('builds correct request data with required fields', function () {
    $request = createHorozShipmentRequest();
    $data = $request->getData();

    expect($data['requestNumber'])->toBe('TEST-001')
        ->and($data['senderCode'])->toBe(12345)
        ->and($data['recipientTitle'])->toBe('EMRAH AYKAT')
        ->and($data['recipientCity'])->toBe('ISTANBUL')
        ->and($data['recipientCounty'])->toBe('SISLI')
        ->and($data['recipientCityCode'])->toBe('34')
        ->and($data['recipientPhoneNumber'])->toBe('05551234567')
        ->and($data['recipientEmail'])->toBe('emrah@example.com')
        ->and($data['recipientAdress'])->toBe('KUSTEPE MAH. MECIDIYEKOY YOLU CAD.')
        ->and($data['paymentMethod'])->toBe('CashPayment')
        ->and($data['shippingType'])->toBe('ShippingRequest');
});

it('uppercases string field values', function () {
    $request = createHorozShipmentRequest([
        'requestNumber' => 'test-order-123',
    ]);
    $data = $request->getData();

    expect($data['requestNumber'])->toBe('TEST-ORDER-123')
        ->and($data['recipientTitle'])->toBe('EMRAH AYKAT')
        ->and($data['recipientCity'])->toBe('ISTANBUL');
});

it('includes sender details when shipFrom is provided', function () {
    $request = createHorozShipmentRequest([
        'shipFrom' => new Address(
            name: 'Kervanci Grup',
            street1: 'Mahmutbey Mah.',
            city: 'Istanbul',
            district: 'Bagcilar',
            state: '34',
            phone: '02124561000',
            email: 'info@kervanci.com',
        ),
    ]);
    $data = $request->getData();

    expect($data['senderTitle'])->toBe('KERVANCI GRUP')
        ->and($data['senderCity'])->toBe('ISTANBUL')
        ->and($data['senderCounty'])->toBe('BAGCILAR')
        ->and($data['senderPhoneNumber'])->toBe('02124561000');
});

it('builds shipping details from packages', function () {
    $request = createHorozShipmentRequest([
        'packages' => [
            new Package(
                weight: 5.0,
                length: 30.0,
                width: 20.0,
                height: 15.0,
                description: 'Electronics',
                quantity: 2,
            ),
        ],
    ]);
    $data = $request->getData();

    expect($data['shippingDetail'])->toHaveCount(1)
        ->and($data['shippingDetail'][0]['productName'])->toBe('ELECTRONICS')
        ->and($data['shippingDetail'][0]['quantity'])->toBe(2)
        ->and($data['shippingDetail'][0]['weightInKg'])->toBe(5.0)
        ->and($data['shippingDetail'][0]['desi'])->toBe(3.0)
        ->and($data['shipmentCount'])->toBe(2)
        ->and($data['totalDesi'])->toBe(6.0);
});

it('creates default shipping detail when no packages', function () {
    $request = createHorozShipmentRequest();
    $data = $request->getData();

    expect($data['shippingDetail'])->toHaveCount(1)
        ->and($data['shippingDetail'][0]['productCode'])->toBe('PKG-1')
        ->and($data['shippingDetail'][0]['productName'])->toBe('PAKET')
        ->and($data['shippingDetail'][0]['quantity'])->toBe(1);
});

it('throws exception when processKey is missing', function () {
    $request = createHorozShipmentRequest(['processKey' => '']);
    $request->getData();
})->throws(InvalidRequestException::class);

it('throws exception when requestNumber is missing', function () {
    $request = createHorozShipmentRequest(['requestNumber' => '']);
    $request->getData();
})->throws(InvalidRequestException::class);

it('throws exception when shipTo is missing', function () {
    $request = new CreateShipmentRequest(
        createMockHttpClient(),
        createMockRequestFactory(),
        createMockStreamFactory(),
    );
    $request->initialize([
        'processKey' => 'test-key-123',
        'requestNumber' => 'TEST-001',
        // shipTo intentionally omitted
    ]);
    $request->getData();
})->throws(InvalidRequestException::class);

it('sets recipientCode to 0 by default', function () {
    $request = createHorozShipmentRequest();
    $data = $request->getData();

    expect($data['recipientCode'])->toBe(0);
});

it('allows custom shipping type', function () {
    $request = createHorozShipmentRequest(['shippingType' => 'Return']);
    $data = $request->getData();

    expect($data['shippingType'])->toBe('Return');
});
