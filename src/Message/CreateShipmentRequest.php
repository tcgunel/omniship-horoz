<?php

declare(strict_types=1);

namespace Omniship\Horoz\Message;

use Omniship\Common\Address;
use Omniship\Common\Enum\PaymentType;
use Omniship\Common\Message\ResponseInterface;
use Omniship\Common\Package;

class CreateShipmentRequest extends AbstractHorozRequest
{
    public function getRequestNumber(): ?string
    {
        return $this->getParameter('requestNumber');
    }

    public function setRequestNumber(string $requestNumber): static
    {
        return $this->setParameter('requestNumber', $requestNumber);
    }

    public function getPaymentType(): ?PaymentType
    {
        return $this->getParameter('paymentType');
    }

    public function setPaymentType(PaymentType $paymentType): static
    {
        return $this->setParameter('paymentType', $paymentType);
    }

    public function getShippingType(): string
    {
        return (string) ($this->getParameter('shippingType') ?? 'ShippingRequest');
    }

    public function setShippingType(string $shippingType): static
    {
        return $this->setParameter('shippingType', $shippingType);
    }

    public function getComment(): ?string
    {
        return $this->getParameter('comment');
    }

    public function setComment(string $comment): static
    {
        return $this->setParameter('comment', $comment);
    }

    public function getRecipientCode(): int
    {
        return (int) ($this->getParameter('recipientCode') ?? 0);
    }

    public function setRecipientCode(int $recipientCode): static
    {
        return $this->setParameter('recipientCode', $recipientCode);
    }

    /**
     * @return array<string, mixed>
     */
    public function getData(): array
    {
        $this->validate('processKey', 'requestNumber', 'shipTo');

        $shipTo = $this->getShipTo();
        assert($shipTo instanceof Address);

        $shipFrom = $this->getShipFrom();
        $packages = $this->getPackages() ?? [];

        $totalDesi = $this->calculateTotalDesi($packages);
        $shipmentCount = $this->calculateTotalParcels($packages);

        $data = [
            'requestNumber' => mb_strtoupper($this->getRequestNumber() ?? ''),
            'requestDate' => date('Y-m-d'),
            'senderCode' => $this->getSenderCode(),
            'recipientCode' => $this->getRecipientCode(),
            'recipientTitle' => mb_strtoupper($shipTo->name ?? $shipTo->company ?? ''),
            'recipientCityCode' => mb_strtoupper($shipTo->state ?? ''),
            'recipientCity' => mb_strtoupper($shipTo->city ?? ''),
            'recipientCounty' => mb_strtoupper($shipTo->district ?? ''),
            'recipientAdress' => mb_strtoupper($this->buildAddressLine($shipTo)),
            'recipientPhoneNumber' => $shipTo->phone ?? '',
            'recipientEmail' => $shipTo->email ?? '',
            'comment' => mb_strtoupper($this->getComment() ?? ''),
            'taxOffice' => '',
            'taxNumber' => $shipTo->taxId ?? '',
            'shipmentCount' => $shipmentCount,
            'totalDesi' => $totalDesi,
            'paymentMethod' => 'CashPayment',
            'shippingType' => $this->getShippingType(),
            'requestedDeliveryDate' => '',
            'requestedDeliveryTime' => '',
            'shippingDetail' => $this->buildShippingDetail($packages),
        ];

        if ($shipFrom !== null) {
            $data['senderTitle'] = mb_strtoupper($shipFrom->name ?? $shipFrom->company ?? '');
            $data['senderCityCode'] = mb_strtoupper($shipFrom->state ?? '');
            $data['senderCity'] = mb_strtoupper($shipFrom->city ?? '');
            $data['senderCounty'] = mb_strtoupper($shipFrom->district ?? '');
            $data['senderAdress'] = mb_strtoupper($this->buildAddressLine($shipFrom));
            $data['senderPhoneNumber'] = $shipFrom->phone ?? '';
            $data['senderEmail'] = $shipFrom->email ?? '';
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function sendData(array $data): ResponseInterface
    {
        $url = $this->getBaseUrl() . '/createShipping';

        /** @var array<string, mixed> $result */
        $result = $this->sendJsonRequest('POST', $url, $data);

        return $this->response = new CreateShipmentResponse($this, $result);
    }

    private function buildAddressLine(Address $address): string
    {
        $parts = array_filter([
            $address->street1,
            $address->street2,
        ]);

        return implode(' ', $parts);
    }

    /**
     * @param Package[] $packages
     * @return array<int, array<string, mixed>>
     */
    private function buildShippingDetail(array $packages): array
    {
        $details = [];

        foreach ($packages as $index => $package) {
            $details[] = [
                'productCode' => mb_strtoupper('PKG-' . ($index + 1)),
                'productName' => mb_strtoupper($package->description ?? 'PAKET'),
                'quantity' => $package->quantity,
                'weightInKg' => $package->weight,
                'desi' => $package->getDesi() ?? 0.0,
                'productCategory' => '',
                'unitInsurance' => 0,
            ];
        }

        if ($details === []) {
            $details[] = [
                'productCode' => 'PKG-1',
                'productName' => 'PAKET',
                'quantity' => 1,
                'weightInKg' => 0.5,
                'desi' => 0.0,
                'productCategory' => '',
                'unitInsurance' => 0,
            ];
        }

        return $details;
    }

    /**
     * @param Package[] $packages
     */
    private function calculateTotalDesi(array $packages): float
    {
        $total = 0.0;

        foreach ($packages as $package) {
            $desi = $package->getDesi() ?? 0.0;
            $total += $desi * $package->quantity;
        }

        return $total;
    }

    /**
     * @param Package[] $packages
     */
    private function calculateTotalParcels(array $packages): int
    {
        $total = 0;

        foreach ($packages as $package) {
            $total += $package->quantity;
        }

        return max($total, 1);
    }
}
