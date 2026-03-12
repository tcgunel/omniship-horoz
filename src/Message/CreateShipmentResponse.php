<?php

declare(strict_types=1);

namespace Omniship\Horoz\Message;

use Omniship\Common\Label;
use Omniship\Common\Message\AbstractResponse;
use Omniship\Common\Message\ShipmentResponse;

class CreateShipmentResponse extends AbstractResponse implements ShipmentResponse
{
    public function isSuccessful(): bool
    {
        return $this->getResponseCode() === 'STA-100';
    }

    public function getMessage(): ?string
    {
        if (!is_array($this->data)) {
            return null;
        }

        return $this->data['responseMessage'] ?? null;
    }

    public function getCode(): ?string
    {
        return $this->getResponseCode();
    }

    public function getShipmentId(): ?string
    {
        // createShipping does not return a shipment ID directly;
        // the requestNumber serves as the reference
        return null;
    }

    public function getTrackingNumber(): ?string
    {
        // Tracking number is obtained via createBarcode() after createShipping()
        return null;
    }

    public function getBarcode(): ?string
    {
        // Barcode is obtained via createBarcode() after createShipping()
        return null;
    }

    public function getLabel(): ?Label
    {
        return null;
    }

    public function getTotalCharge(): ?float
    {
        return null;
    }

    public function getCurrency(): ?string
    {
        return null;
    }

    private function getResponseCode(): ?string
    {
        if (!is_array($this->data) || !isset($this->data['responseCode'])) {
            return null;
        }

        return (string) $this->data['responseCode'];
    }
}
