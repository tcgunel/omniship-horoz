<?php

declare(strict_types=1);

use Omniship\Common\Enum\LabelFormat;
use Omniship\Horoz\Message\CreateBarcodeRequest;
use Omniship\Horoz\Message\CreateBarcodeResponse;

use function Omniship\Horoz\Tests\createMockHttpClient;
use function Omniship\Horoz\Tests\createMockRequestFactory;
use function Omniship\Horoz\Tests\createMockStreamFactory;

function createHorozBarcodeResponseWith(array $data): CreateBarcodeResponse
{
    $request = new CreateBarcodeRequest(
        createMockHttpClient(),
        createMockRequestFactory(),
        createMockStreamFactory(),
    );

    return new CreateBarcodeResponse($request, $data);
}

it('parses successful createBarcode response', function () {
    $response = createHorozBarcodeResponseWith([
        'response' => [
            'responseCode' => 'STA-100',
            'responseMessage' => 'Kayit islemi basarili',
            'barcodeList' => [
                [
                    'senderTitle' => 'TEST FIRMA A.S.',
                    'trackingNumber' => 'M000006',
                    'transactionDate' => '2024-01-15 10:30:00',
                    'waybillNumber' => '22765482',
                    'recipientBranchName' => 'ANADOLU',
                    'senderBranchName' => 'AVRUPA',
                    'shippingType' => 'KARGO',
                    'recipientTitle' => 'EMRAH AYKAT',
                    'recipientAdress' => 'KUSTEPE MAH.',
                    'recipientCity' => 'ISTANBUL',
                    'recipientArea' => 'SISLI',
                    'operation1' => 'RUT-11',
                    'operation2' => null,
                    'quantity' => 1,
                    'barcode' => '1-824490000100001358',
                    'zplContent' => '^XA\n^FS\n^XZ',
                ],
            ],
        ],
    ]);

    expect($response->isSuccessful())->toBeTrue()
        ->and($response->getCode())->toBe('STA-100')
        ->and($response->getMessage())->toBe('Kayit islemi basarili')
        ->and($response->getTrackingNumber())->toBe('M000006')
        ->and($response->getShipmentId())->toBe('22765482')
        ->and($response->getWaybillNumber())->toBe('22765482')
        ->and($response->getBarcode())->toBe('1-824490000100001358')
        ->and($response->getRecipientBranchName())->toBe('ANADOLU')
        ->and($response->getSenderBranchName())->toBe('AVRUPA');
});

it('returns ZPL label from createBarcode response', function () {
    $response = createHorozBarcodeResponseWith([
        'response' => [
            'responseCode' => 'STA-100',
            'responseMessage' => 'Kayit islemi basarili',
            'barcodeList' => [
                [
                    'trackingNumber' => 'M000006',
                    'waybillNumber' => '22765482',
                    'barcode' => '1-824490000100001358',
                    'zplContent' => '^XA\n^FS\n^CF0,50\n^XZ',
                    'quantity' => 1,
                ],
            ],
        ],
    ]);

    $label = $response->getLabel();

    expect($label)->not->toBeNull()
        ->and($label->format)->toBe(LabelFormat::ZPL)
        ->and($label->content)->toBe('^XA\n^FS\n^CF0,50\n^XZ')
        ->and($label->trackingNumber)->toBe('M000006')
        ->and($label->barcode)->toBe('1-824490000100001358')
        ->and($label->shipmentId)->toBe('22765482');
});

it('parses error createBarcode response', function () {
    $response = createHorozBarcodeResponseWith([
        'response' => [
            'responseCode' => 'ERR-100',
            'responseMessage' => 'Islemin yurutulmesi sirasinda bir ic hata olustu.',
            'barcodeList' => [],
        ],
    ]);

    expect($response->isSuccessful())->toBeFalse()
        ->and($response->getCode())->toBe('ERR-100')
        ->and($response->getMessage())->toBe('Islemin yurutulmesi sirasinda bir ic hata olustu.')
        ->and($response->getTrackingNumber())->toBeNull()
        ->and($response->getBarcode())->toBeNull()
        ->and($response->getShipmentId())->toBeNull()
        ->and($response->getLabel())->toBeNull();
});

it('returns null label when zplContent is empty', function () {
    $response = createHorozBarcodeResponseWith([
        'response' => [
            'responseCode' => 'STA-100',
            'responseMessage' => 'Kayit islemi basarili',
            'barcodeList' => [
                [
                    'trackingNumber' => 'M000006',
                    'waybillNumber' => '22765482',
                    'barcode' => '1-824490000100001358',
                    'zplContent' => '',
                    'quantity' => 1,
                ],
            ],
        ],
    ]);

    expect($response->getLabel())->toBeNull();
});

it('returns null for charge and currency', function () {
    $response = createHorozBarcodeResponseWith([
        'response' => [
            'responseCode' => 'STA-100',
            'responseMessage' => 'Kayit islemi basarili',
            'barcodeList' => [
                [
                    'trackingNumber' => 'M000006',
                    'barcode' => '1-824490000100001358',
                    'quantity' => 1,
                ],
            ],
        ],
    ]);

    expect($response->getTotalCharge())->toBeNull()
        ->and($response->getCurrency())->toBeNull();
});

it('handles empty barcodeList', function () {
    $response = createHorozBarcodeResponseWith([
        'response' => [
            'responseCode' => 'STA-100',
            'responseMessage' => 'Kayit islemi basarili',
            'barcodeList' => [],
        ],
    ]);

    expect($response->getTrackingNumber())->toBeNull()
        ->and($response->getBarcode())->toBeNull()
        ->and($response->getShipmentId())->toBeNull()
        ->and($response->getLabel())->toBeNull();
});

it('returns raw data', function () {
    $data = [
        'response' => [
            'responseCode' => 'STA-100',
            'responseMessage' => 'Kayit islemi basarili',
            'barcodeList' => [],
        ],
    ];
    $response = createHorozBarcodeResponseWith($data);

    expect($response->getData())->toBe($data);
});

it('returns ZPL content string', function () {
    $response = createHorozBarcodeResponseWith([
        'response' => [
            'responseCode' => 'STA-100',
            'responseMessage' => 'Kayit islemi basarili',
            'barcodeList' => [
                [
                    'trackingNumber' => 'M000006',
                    'zplContent' => '^XA\n^FO10,10\n^BCN,100,Y,N,N\n^FD12345^FS\n^XZ',
                    'quantity' => 1,
                ],
            ],
        ],
    ]);

    expect($response->getZplContent())->toBe('^XA\n^FO10,10\n^BCN,100,Y,N,N\n^FD12345^FS\n^XZ');
});
