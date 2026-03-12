<?php

declare(strict_types=1);

namespace Omniship\Horoz\Message;

use Omniship\Common\Message\AbstractResponse;
use Omniship\Common\Message\CancelResponse;

class CancelShipmentResponse extends AbstractResponse implements CancelResponse
{
    public function isSuccessful(): bool
    {
        return $this->getResponseCode() === 'STA-100';
    }

    public function isCancelled(): bool
    {
        return $this->isSuccessful();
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

    private function getResponseCode(): ?string
    {
        if (!is_array($this->data) || !isset($this->data['responseCode'])) {
            return null;
        }

        return (string) $this->data['responseCode'];
    }
}
