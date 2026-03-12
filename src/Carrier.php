<?php

declare(strict_types=1);

namespace Omniship\Horoz;

use Omniship\Common\AbstractHttpCarrier;
use Omniship\Common\Message\RequestInterface;
use Omniship\Horoz\Message\CancelShipmentRequest;
use Omniship\Horoz\Message\CreateBarcodeRequest;
use Omniship\Horoz\Message\CreateShipmentRequest;

class Carrier extends AbstractHttpCarrier
{
    private const BASE_URL_PRODUCTION = 'http://b2b.horoz.com.tr:7800/horozshipping/v1';
    private const BASE_URL_TEST = 'http://b2b.horoz.com.tr:7800/horozshipping_test/v1';

    public function getName(): string
    {
        return 'Horoz Lojistik';
    }

    public function getShortName(): string
    {
        return 'Horoz';
    }

    /**
     * @return array<string, mixed>
     */
    public function getDefaultParameters(): array
    {
        return [
            'processKey' => '',
            'senderCode' => 0,
            'testMode' => false,
        ];
    }

    public function getProcessKey(): string
    {
        return (string) $this->getParameter('processKey');
    }

    public function setProcessKey(string $processKey): static
    {
        return $this->setParameter('processKey', $processKey);
    }

    public function getSenderCode(): int
    {
        return (int) $this->getParameter('senderCode');
    }

    public function setSenderCode(int $senderCode): static
    {
        return $this->setParameter('senderCode', $senderCode);
    }

    /**
     * @param array<string, mixed> $options
     */
    public function createShipment(array $options = []): RequestInterface
    {
        return $this->createRequest(CreateShipmentRequest::class, $options);
    }

    /**
     * Create barcode after shipment creation.
     * Returns tracking number, barcode, and ZPL label content.
     *
     * @param array<string, mixed> $options
     */
    public function createBarcode(array $options = []): RequestInterface
    {
        return $this->createRequest(CreateBarcodeRequest::class, $options);
    }

    /**
     * @param array<string, mixed> $options
     */
    public function cancelShipment(array $options = []): RequestInterface
    {
        return $this->createRequest(CancelShipmentRequest::class, $options);
    }

    public function getBaseUrl(): string
    {
        return $this->getTestMode() ? self::BASE_URL_TEST : self::BASE_URL_PRODUCTION;
    }
}
