<?php

declare(strict_types=1);

use Omniship\Horoz\Carrier;
use Omniship\Horoz\Message\CancelShipmentRequest;
use Omniship\Horoz\Message\CreateBarcodeRequest;
use Omniship\Horoz\Message\CreateShipmentRequest;

use function Omniship\Horoz\Tests\createMockHttpClient;
use function Omniship\Horoz\Tests\createMockRequestFactory;
use function Omniship\Horoz\Tests\createMockStreamFactory;

beforeEach(function () {
    $this->carrier = new Carrier(
        createMockHttpClient(),
        createMockRequestFactory(),
        createMockStreamFactory(),
    );
    $this->carrier->initialize([
        'processKey' => 'test-process-key-123',
        'senderCode' => 12345,
        'testMode' => true,
    ]);
});

it('has the correct name', function () {
    expect($this->carrier->getName())->toBe('Horoz Lojistik')
        ->and($this->carrier->getShortName())->toBe('Horoz');
});

it('has correct default parameters', function () {
    $carrier = new Carrier(
        createMockHttpClient(),
        createMockRequestFactory(),
        createMockStreamFactory(),
    );
    $carrier->initialize();

    expect($carrier->getProcessKey())->toBe('')
        ->and($carrier->getSenderCode())->toBe(0)
        ->and($carrier->getTestMode())->toBeFalse();
});

it('initializes with custom parameters', function () {
    expect($this->carrier->getProcessKey())->toBe('test-process-key-123')
        ->and($this->carrier->getSenderCode())->toBe(12345)
        ->and($this->carrier->getTestMode())->toBeTrue();
});

it('returns test base URL in test mode', function () {
    expect($this->carrier->getBaseUrl())->toContain('horozshipping_test');
});

it('returns production base URL in production mode', function () {
    $this->carrier->setTestMode(false);
    expect($this->carrier->getBaseUrl())->toContain('horozshipping/v1')
        ->and($this->carrier->getBaseUrl())->not->toContain('test');
});

it('supports createShipment method', function () {
    expect($this->carrier->supports('createShipment'))->toBeTrue();
});

it('supports createBarcode method', function () {
    expect($this->carrier->supports('createBarcode'))->toBeTrue();
});

it('supports cancelShipment method', function () {
    expect($this->carrier->supports('cancelShipment'))->toBeTrue();
});

it('creates a CreateShipmentRequest', function () {
    $request = $this->carrier->createShipment([
        'requestNumber' => 'TEST-001',
    ]);

    expect($request)->toBeInstanceOf(CreateShipmentRequest::class);
});

it('creates a CreateBarcodeRequest', function () {
    $request = $this->carrier->createBarcode([
        'requestNumber' => 'TEST-001',
    ]);

    expect($request)->toBeInstanceOf(CreateBarcodeRequest::class);
});

it('creates a CancelShipmentRequest', function () {
    $request = $this->carrier->cancelShipment([
        'requestNumber' => 'TEST-001',
    ]);

    expect($request)->toBeInstanceOf(CancelShipmentRequest::class);
});

it('passes carrier parameters to requests', function () {
    /** @var CreateShipmentRequest $request */
    $request = $this->carrier->createShipment([
        'requestNumber' => 'TEST-001',
    ]);

    expect($request->getProcessKey())->toBe('test-process-key-123')
        ->and($request->getSenderCode())->toBe(12345)
        ->and($request->getTestMode())->toBeTrue();
});
