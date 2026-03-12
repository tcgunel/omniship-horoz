<?php

declare(strict_types=1);

namespace Omniship\Horoz\Message;

use Omniship\Common\Enum\LabelFormat;
use Omniship\Common\Label;
use Omniship\Common\Message\AbstractResponse;
use Omniship\Common\Message\ShipmentResponse;

class CreateBarcodeResponse extends AbstractResponse implements ShipmentResponse
{
    public function isSuccessful(): bool
    {
        return $this->getResponseCode() === 'STA-100';
    }

    public function getMessage(): ?string
    {
        $response = $this->getResponseData();

        if ($response === null) {
            return null;
        }

        return $response['responseMessage'] ?? null;
    }

    public function getCode(): ?string
    {
        return $this->getResponseCode();
    }

    public function getShipmentId(): ?string
    {
        $barcode = $this->getFirstBarcode();

        if ($barcode === null) {
            return null;
        }

        return $barcode['waybillNumber'] ?? null;
    }

    public function getTrackingNumber(): ?string
    {
        $barcode = $this->getFirstBarcode();

        if ($barcode === null) {
            return null;
        }

        return $barcode['trackingNumber'] ?? null;
    }

    public function getBarcode(): ?string
    {
        $barcode = $this->getFirstBarcode();

        if ($barcode === null) {
            return null;
        }

        return $barcode['barcode'] ?? null;
    }

    public function getLabel(): ?Label
    {
        $barcode = $this->getFirstBarcode();

        if ($barcode === null) {
            return null;
        }

        $zplContent = $barcode['zplContent'] ?? null;

        if ($zplContent === null || $zplContent === '') {
            return null;
        }

        return new Label(
            trackingNumber: $this->getTrackingNumber() ?? '',
            content: $zplContent,
            format: LabelFormat::ZPL,
            barcode: $this->getBarcode(),
            shipmentId: $this->getShipmentId(),
        );
    }

    public function getTotalCharge(): ?float
    {
        return null;
    }

    public function getCurrency(): ?string
    {
        return null;
    }

    public function getWaybillNumber(): ?string
    {
        return $this->getShipmentId();
    }

    public function getRecipientBranchName(): ?string
    {
        $barcode = $this->getFirstBarcode();

        return $barcode['recipientBranchName'] ?? null;
    }

    public function getSenderBranchName(): ?string
    {
        $barcode = $this->getFirstBarcode();

        return $barcode['senderBranchName'] ?? null;
    }

    public function getZplContent(): ?string
    {
        $barcode = $this->getFirstBarcode();

        return $barcode['zplContent'] ?? null;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function getFirstBarcode(): ?array
    {
        $response = $this->getResponseData();

        if ($response === null) {
            return null;
        }

        $barcodeList = $response['barcodeList'] ?? null;

        if (!is_array($barcodeList) || $barcodeList === []) {
            return null;
        }

        /** @var array<string, mixed> */
        return $barcodeList[0];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function getResponseData(): ?array
    {
        if (!is_array($this->data)) {
            return null;
        }

        // Response format: {"response": {"responseCode": "...", "barcodeList": [...]}}
        if (isset($this->data['response']) && is_array($this->data['response'])) {
            /** @var array<string, mixed> */
            return $this->data['response'];
        }

        // Direct format: {"responseCode": "...", "barcodeList": [...]}
        if (isset($this->data['responseCode'])) {
            /** @var array<string, mixed> */
            return $this->data;
        }

        return null;
    }

    private function getResponseCode(): ?string
    {
        $response = $this->getResponseData();

        if ($response === null) {
            return null;
        }

        return isset($response['responseCode']) ? (string) $response['responseCode'] : null;
    }
}
