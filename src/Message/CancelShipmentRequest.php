<?php

declare(strict_types=1);

namespace Omniship\Horoz\Message;

use Omniship\Common\Message\ResponseInterface;

class CancelShipmentRequest extends AbstractHorozRequest
{
    public function getRequestNumber(): ?string
    {
        return $this->getParameter('requestNumber');
    }

    public function setRequestNumber(string $requestNumber): static
    {
        return $this->setParameter('requestNumber', $requestNumber);
    }

    /**
     * @return array<string, mixed>
     */
    public function getData(): array
    {
        $this->validate('processKey', 'requestNumber');

        return [
            'requestNumber' => $this->getRequestNumber() ?? '',
        ];
    }

    /**
     * @param array<string, mixed> $data
     */
    public function sendData(array $data): ResponseInterface
    {
        $url = $this->getBaseUrl() . '/cancelShipping';

        /** @var array<string, mixed> $result */
        $result = $this->sendJsonRequest('POST', $url, $data);

        return $this->response = new CancelShipmentResponse($this, $result);
    }
}
