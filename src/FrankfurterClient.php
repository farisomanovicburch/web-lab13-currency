<?php
namespace App;

/**
 * The only class that talks to the outside world. Frankfurter needs no API key.
 * An API that needs a key: read it with getenv('API_KEY') – never write it into the code.
 */
class FrankfurterClient
{
    private const URL = 'https://api.frankfurter.dev/v1/latest';

    public function latest(string $base = 'EUR', array $symbols = []): array
    {
        $query = ['base' => strtoupper($base)];
        if (!empty($symbols)) {
            $query['symbols'] = implode(',', array_map('strtoupper', $symbols));
        }

        $url = self::URL . '?' . http_build_query($query);
        $context = stream_context_create(['http' => ['timeout' => 8, 'ignore_errors' => true]]);
        $body = @file_get_contents($url, false, $context);
        if ($body === false) {
            throw new \RuntimeException('The Frankfurter API cannot be reached.');
        }

        $data = json_decode($body, true);
        if (!is_array($data)) {
            throw new \RuntimeException('The Frankfurter API sent no JSON.');
        }

        return $data;
    }
}