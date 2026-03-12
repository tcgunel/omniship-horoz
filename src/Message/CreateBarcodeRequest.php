<?php

declare(strict_types=1);

namespace Omniship\Horoz\Message;

use Omniship\Common\Message\ResponseInterface;

class CreateBarcodeRequest extends AbstractHorozRequest
{
    public function getRequestNumber(): ?string
    {
        return $this->getParameter('requestNumber');
    }

    public function setRequestNumber(string $requestNumber): static
    {
        return $this->setParameter('requestNumber', $requestNumber);
    }

    public function getPartNumber(): int
    {
        return (int) ($this->getParameter('partNumber') ?? 1);
    }

    public function setPartNumber(int $partNumber): static
    {
        return $this->setParameter('partNumber', $partNumber);
    }

    public function getQuantity(): int
    {
        return (int) ($this->getParameter('quantity') ?? 1);
    }

    public function setQuantity(int $quantity): static
    {
        return $this->setParameter('quantity', $quantity);
    }

    public function getDesi(): float
    {
        return (float) ($this->getParameter('desi') ?? 0.0);
    }

    public function setDesi(float $desi): static
    {
        return $this->setParameter('desi', $desi);
    }

    public function getWeightInKg(): float
    {
        return (float) ($this->getParameter('weightInKg') ?? 0.0);
    }

    public function setWeightInKg(float $weightInKg): static
    {
        return $this->setParameter('weightInKg', $weightInKg);
    }

    /**
     * @return array<string, mixed>
     */
    public function getData(): array
    {
        $this->validate('processKey', 'requestNumber');

        return [
            'requestNumber' => $this->getRequestNumber() ?? '',
            'partNumber' => $this->getPartNumber(),
            'quantity' => $this->getQuantity(),
            'desi' => $this->getDesi(),
            'weightInKg' => $this->getWeightInKg(),
        ];
    }

    /**
     * @param array<string, mixed> $data
     */
    public function sendData(array $data): ResponseInterface
    {
        $url = $this->getBaseUrl() . '/createBarcode';

        /** @var array<string, mixed> $result */
        $result = $this->sendJsonRequest('POST', $url, $data);

        return $this->response = new CreateBarcodeResponse($this, $result);
    }
}
