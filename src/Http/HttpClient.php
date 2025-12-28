<?php

declare(strict_types=1);

namespace CloudApi\WhatsApp\Http;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\ServerException;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;
use CloudApi\WhatsApp\Exceptions\ApiException;
use CloudApi\WhatsApp\Exceptions\AuthenticationException;

/**
 * HTTP client for WhatsApp Cloud API.
 */
class HttpClient
{
    private const BASE_URL = 'https://graph.facebook.com';
    private const DEFAULT_API_VERSION = 'v18.0';

    private Client $client;
    private LoggerInterface $logger;
    private string $accessToken;
    private string $apiVersion;
    private int $timeout;
    private int $retryAttempts;
    private int $retryDelay;

    public function __construct(
        string $accessToken,
        string $apiVersion = self::DEFAULT_API_VERSION,
        int $timeout = 30,
        int $retryAttempts = 3,
        int $retryDelay = 1000,
        ?LoggerInterface $logger = null,
        ?Client $client = null
    ) {
        $this->accessToken = $accessToken;
        $this->apiVersion = $apiVersion;
        $this->timeout = $timeout;
        $this->retryAttempts = $retryAttempts;
        $this->retryDelay = $retryDelay;
        $this->logger = $logger ?? new NullLogger();

        $this->client = $client ?? new Client([
            'base_uri' => self::BASE_URL . '/' . $this->apiVersion . '/',
            'timeout' => $this->timeout,
            'headers' => [
                'Authorization' => 'Bearer ' . $this->accessToken,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
        ]);
    }

    /**
     * Send a GET request.
     */
    public function get(string $endpoint, array $query = []): array
    {
        return $this->request('GET', $endpoint, ['query' => $query]);
    }

    /**
     * Send a POST request.
     */
    public function post(string $endpoint, array $data = []): array
    {
        return $this->request('POST', $endpoint, ['json' => $data]);
    }

    /**
     * Send a DELETE request.
     */
    public function delete(string $endpoint, array $query = []): array
    {
        return $this->request('DELETE', $endpoint, ['query' => $query]);
    }

    /**
     * Upload media file.
     */
    public function uploadMedia(string $phoneNumberId, string $filePath, string $mimeType): array
    {
        $endpoint = "{$phoneNumberId}/media";

        return $this->request('POST', $endpoint, [
            'multipart' => [
                [
                    'name' => 'file',
                    'contents' => fopen($filePath, 'r'),
                    'filename' => basename($filePath),
                ],
                [
                    'name' => 'type',
                    'contents' => $mimeType,
                ],
                [
                    'name' => 'messaging_product',
                    'contents' => 'whatsapp',
                ],
            ],
        ], false);
    }

    /**
     * Download media file.
     */
    public function downloadMedia(string $mediaUrl): string
    {
        $response = $this->client->get($mediaUrl, [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->accessToken,
            ],
        ]);

        return $response->getBody()->getContents();
    }

    /**
     * Send HTTP request with retry logic.
     */
    private function request(string $method, string $endpoint, array $options = [], bool $json = true): array
    {
        $attempt = 0;
        $lastException = null;

        while ($attempt < $this->retryAttempts) {
            $attempt++;

            try {
                $this->logger->debug("WhatsApp API Request", [
                    'method' => $method,
                    'endpoint' => $endpoint,
                    'attempt' => $attempt,
                ]);

                // For non-JSON requests (multipart), don't include Content-Type header
                if (!$json && isset($options['multipart'])) {
                    $options['headers'] = [
                        'Authorization' => 'Bearer ' . $this->accessToken,
                    ];
                }

                $response = $this->client->request($method, $endpoint, $options);
                $body = $response->getBody()->getContents();
                $data = json_decode($body, true) ?? [];

                $this->logger->debug("WhatsApp API Response", [
                    'status' => $response->getStatusCode(),
                    'body' => $data,
                ]);

                return $data;
            } catch (ClientException $e) {
                $response = $e->getResponse();
                $statusCode = $response->getStatusCode();
                $body = json_decode($response->getBody()->getContents(), true) ?? [];

                $this->logger->error("WhatsApp API Client Error", [
                    'status' => $statusCode,
                    'body' => $body,
                    'attempt' => $attempt,
                ]);

                if ($statusCode === 401) {
                    throw AuthenticationException::invalidToken();
                }

                $apiException = ApiException::fromResponse($body, $statusCode);

                // Don't retry client errors except rate limits
                if (!$apiException->isRetryable()) {
                    throw $apiException;
                }

                $lastException = $apiException;
            } catch (ServerException $e) {
                $response = $e->getResponse();
                $statusCode = $response->getStatusCode();
                $body = json_decode($response->getBody()->getContents(), true) ?? [];

                $this->logger->error("WhatsApp API Server Error", [
                    'status' => $statusCode,
                    'body' => $body,
                    'attempt' => $attempt,
                ]);

                $lastException = ApiException::fromResponse($body, $statusCode);
            } catch (GuzzleException $e) {
                $this->logger->error("WhatsApp API Request Failed", [
                    'error' => $e->getMessage(),
                    'attempt' => $attempt,
                ]);

                $lastException = new ApiException(
                    'Failed to connect to WhatsApp API: ' . $e->getMessage(),
                    0,
                    $e
                );
            }

            // Wait before retrying
            if ($attempt < $this->retryAttempts) {
                $delay = $this->retryDelay * $attempt;
                $this->logger->debug("Retrying in {$delay}ms...");
                usleep($delay * 1000);
            }
        }

        throw $lastException ?? new ApiException('Unknown error occurred');
    }

    /**
     * Get the base URL.
     */
    public function getBaseUrl(): string
    {
        return self::BASE_URL . '/' . $this->apiVersion;
    }

    /**
     * Get the API version.
     */
    public function getApiVersion(): string
    {
        return $this->apiVersion;
    }
}
