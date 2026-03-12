<?php

declare(strict_types=1);

namespace Omniship\Horoz\Message;

use Omniship\Common\Message\AbstractHttpRequest;

abstract class AbstractHorozRequest extends AbstractHttpRequest
{
    private const BASE_URL_PRODUCTION = 'http://b2b.horoz.com.tr:7800/horozshipping/v1';
    private const BASE_URL_TEST = 'http://b2b.horoz.com.tr:7800/horozshipping_test/v1';

    public function getProcessKey(): ?string
    {
        return $this->getParameter('processKey');
    }

    public function setProcessKey(string $processKey): static
    {
        return $this->setParameter('processKey', $processKey);
    }

    public function getSenderCode(): int
    {
        return (int) ($this->getParameter('senderCode') ?? 0);
    }

    public function setSenderCode(int $senderCode): static
    {
        return $this->setParameter('senderCode', $senderCode);
    }

    protected function getBaseUrl(): string
    {
        return $this->getTestMode()
            ? self::BASE_URL_TEST
            : self::BASE_URL_PRODUCTION;
    }

    /**
     * @return array<string, string>
     */
    protected function getDefaultHeaders(): array
    {
        return [
            'processKey' => $this->getProcessKey() ?? '',
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }

    /**
     * @param array<string, mixed> $jsonData
     * @return array<string, mixed>
     */
    protected function sendJsonRequest(string $method, string $url, array $jsonData = []): array
    {
        $headers = $this->getDefaultHeaders();
        $body = $jsonData !== [] ? json_encode($jsonData, JSON_THROW_ON_ERROR) : null;

        if ($method === 'GET') {
            $body = null;
        }

        $response = $this->sendHttpRequest(
            method: $method,
            url: $url,
            headers: $headers,
            body: $body,
        );

        $responseBody = (string) $response->getBody();

        if ($responseBody === '') {
            return [];
        }

        /** @var array<string, mixed> */
        return json_decode($responseBody, true, 512, JSON_THROW_ON_ERROR);
    }
}
