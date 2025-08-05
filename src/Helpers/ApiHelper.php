<?php

namespace Esoftdream\Api\Helpers;

use ReflectionMethod;
use InvalidArgumentException;

/**
 * API Helper Class
 * 
 * Provides utility methods for generating cURL commands and HTTP requests
 * 
 * @package Esoftdream\Api\Helpers
 * @author Esoftdream Team
 */
class ApiHelper
{
    /**
     * Headers to be excluded from cURL commands and HTTP requests
     */
    private const EXCLUDED_HEADERS = ['Content-Length', 'User-Agent', 'Host'];

    /**
     * Generates a cURL command string.
     *
     * @param string                      $methodType The HTTP method type (GET, POST, PUT, PATCH, DELETE).
     * @param string                      $url        The endpoint URL to send the request to.
     * @param array<string, array|string> $headers    An associative array of headers to include in the cURL command, where the key is the header name and the value is the header content.
     * @param string                      $body       A JSON-formatted string representing the data to be sent as the request body.
     *
     * @return string The generated cURL command string.
     */
    public static function generateCurlCommand(string $methodType, string $url, array $headers, string $body): string
    {
        // Format headers into curl command format, excluding specific headers
        $headerString = '';

        foreach ($headers as $key => $value) {
            // Convert array values to a comma-separated string
            if (is_array($value)) {
                $value = implode(', ', $value);
            }

            if (!in_array($key, self::EXCLUDED_HEADERS)) {
                $headerString .= "--header '" . $key . ': ' . $value . "' \\\n";
            }
        }

        // Generate the full curl command string
        return 'curl --location --request ' . strtoupper($methodType) . " '" . $url . "' \\\n" .
            $headerString .
            "--data-raw '" . $body . "'";
    }

    /**
     * Generates an HTTP request string from the given headers.
     *
     * @param string                      $method  The HTTP method (GET, POST, PUT, PATCH, DELETE).
     * @param array<string, array|string> $headers An associative array containing HTTP method, endpoint, and headers.
     *
     * @return string The generated HTTP request string.
     */
    public static function generateHttpRequest(string $method, array $headers): string
    {
        $url         = $headers['url'] ?? '/';
        $httpVersion = $headers['httpVersion'] ?? 'HTTP/1.1';

        // Remove url, and httpVersion from headers
        unset($headers['url'], $headers['httpVersion']);

        // Extract endpoint from URL
        $parsedUrl = parse_url($url);
        $endpoint  = $parsedUrl['path'] ?? '/';

        // Format headers into HTTP request format, excluding specific headers
        $headerString = '';

        foreach ($headers as $key => $value) {
            // Convert array values to a comma-separated string
            if (is_array($value)) {
                $value = implode(', ', $value);
            }

            $headerString .= $key . ': ' . $value . "\r\n";
        }

        // Add final newline to separate headers from the body
        $headerString .= "\r\n";

        // Generate the full HTTP request string
        return strtoupper($method) . ' ' . $endpoint . ' ' . $httpVersion . "\r\n" .
            $headerString;
    }

    /**
     * Get details of a class and method where the current code is executed.
     *
     * @param object $object Instance of the class.
     *
     * @return array Details about the class and method.
     * @throws InvalidArgumentException When the provided argument is not an object.
     */
    public static function getClassMethodDetails($object): array
    {
        if (!is_object($object)) {
            throw new InvalidArgumentException('The provided argument is not an object.');
        }

        $class  = get_class($object);
        $method = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2)[1]['function'] ?? null;

        return [
            'class'           => $class,
            'method'          => $method,
            'declaring_class' => (new ReflectionMethod($object, $method))->getDeclaringClass()->getName() ?? null,
            'defined_on_line' => (new ReflectionMethod($object, $method))->getStartLine() ?? null,
        ];
    }

    /**
     * Format headers for logging or display purposes
     *
     * @param array<string, array|string> $headers Headers to format
     * @return string Formatted headers string
     */
    public static function formatHeaders(array $headers): string
    {
        $formattedHeaders = [];

        foreach ($headers as $key => $value) {
            if (is_array($value)) {
                $value = implode(', ', $value);
            }

            if (!in_array($key, self::EXCLUDED_HEADERS)) {
                $formattedHeaders[] = $key . ': ' . $value;
            }
        }

        return implode("\n", $formattedHeaders);
    }

    /**
     * Validate HTTP method
     *
     * @param string $method HTTP method to validate
     * @return bool True if valid, false otherwise
     */
    public static function isValidHttpMethod(string $method): bool
    {
        $validMethods = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'HEAD', 'OPTIONS'];
        return in_array(strtoupper($method), $validMethods);
    }

    /**
     * Clean and validate URL
     *
     * @param string $url URL to validate
     * @return string Cleaned URL
     * @throws InvalidArgumentException When URL is invalid
     */
    public static function validateUrl(string $url): string
    {
        $cleanedUrl = filter_var($url, FILTER_SANITIZE_URL);

        if (!filter_var($cleanedUrl, FILTER_VALIDATE_URL)) {
            throw new InvalidArgumentException('Invalid URL provided: ' . $url);
        }

        return $cleanedUrl;
    }
}

// Backward compatibility functions (deprecated - use class methods instead)
if (!function_exists('generate_curl_command')) {
    /**
     * @deprecated Use ApiHelper::generateCurlCommand() instead
     */
    function generate_curl_command(string $methodType, string $url, array $headers, string $body): string
    {
        return ApiHelper::generateCurlCommand($methodType, $url, $headers, $body);
    }
}

if (!function_exists('generate_http_request')) {
    /**
     * @deprecated Use ApiHelper::generateHttpRequest() instead
     */
    function generate_http_request(string $method, array $headers): string
    {
        return ApiHelper::generateHttpRequest($method, $headers);
    }
}

if (!function_exists('get_class_method_details')) {
    /**
     * @deprecated Use ApiHelper::getClassMethodDetails() instead
     */
    function get_class_method_details($object): array
    {
        return ApiHelper::getClassMethodDetails($object);
    }
}
