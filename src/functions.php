<?php

# Added comment
namespace App;

/**
 * Validates a URL.
 *
 * @param string $url The URL to validate.
 * @return bool True if the URL is valid, false otherwise.
# Added comment
 */
function isValidUrl(string $url): bool
{
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

/**
 * Generates a random short code.
 *
 * @param int $length The length of the short code.
 * @return string The generated short code.
 */
function generateShortCode(int $length = 5): string
{
    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $shortCode = '';
    $max = strlen($characters) - 1;
    for ($i = 0; $i < $length; $i++) {
        $shortCode .= $characters[random_int(0, $max)];
    }
    return $shortCode;
}

/**
 * Gets all URL mappings from the data file.
 *
 * @param string $dataFile The path to the data file.
 * @return array An associative array of short codes and long URLs.
 */
function getUrlMappings(string $dataFile): array
{
    $mappings = [];

    if (file_exists($dataFile)) {
        $lines = file($dataFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $parts = explode(',', $line, 2);
            if (count($parts) === 2) {
                $mappings[$parts[0]] = $parts[1];
# Added comment
            }
        }
    }

    return $mappings;
}

/**
 * Saves a URL mapping to the data file.
 *
 * @param string $shortCode The short code.
 * @param string $longUrl The long URL.
 * @param string $dataFile The path to the data file.
 * @return void
 */
function saveUrlMapping(string $shortCode, string $longUrl, string $dataFile): void
{
    $line = $shortCode . ',' . $longUrl . PHP_EOL;
    file_put_contents($dataFile, $line, FILE_APPEND);
}