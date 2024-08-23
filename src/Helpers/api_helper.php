<?php

/**
 * Generates a cURL command string.
 *
 * @param string $methodType The HTTP method type (GET, POST, PUT, PATCH, DELETE).
 * @param string $url The endpoint URL to send the POST request to.
 * @param array<string, array|string> $headers An associative array of headers to include in the cURL command, where the key is the header name and the value is the header content.
 * @param string $body A JSON-formatted string representing the data to be sent as the POST body.
 *
 * @return string The generated cURL command string.
 */
function generate_curl_command(string $methodType,string $url, array $headers, string $body): string {
    // Headers to be excluded
    $excludedHeaders = ['Content-Length', 'User-Agent', 'Host'];

    // Format headers into curl command format, excluding specific headers
    $headerString = '';
    foreach ($headers as $key => $value) {
        // Convert array values to a comma-separated string
        if (is_array($value)) {
            $value = implode(', ', $value);
        }

        if (!in_array($key, $excludedHeaders)) {
            $headerString .= "--header '" . $key . ": " . $value . "' \\\n";
        }
    }

    // Generate the full curl command string
    $curlCommand = "curl --location --request " . strtoupper($methodType) . " '" . $url . "' \\\n" .
                   $headerString .
                   "--data-raw '" . $body . "'";

    return $curlCommand;
}

/**
 * Generates an HTTP request string from the given headers.
 *
 * @param array<string, array|string> $headers An associative array containing HTTP method, endpoint, and headers.

 * @return string The generated HTTP request string.
 */
function generate_http_request(string $method, array $headers): string {
    $url = $headers['url'] ?? '/';
    $httpVersion = $headers['httpVersion'] ?? 'HTTP/1.1';

    // Remove url, and httpVersion from headers
    unset($headers['url'], $headers['httpVersion']);

    // Extract endpoint from URL
    $parsedUrl = parse_url($url);
    $endpoint = $parsedUrl['path'] ?? '/';

    // Format headers into HTTP request format, excluding specific headers
    $headerString = '';
    foreach ($headers as $key => $value) {
        // Convert array values to a comma-separated string
        if (is_array($value)) {
            $value = implode(', ', $value);
        }

        $headerString .= $key . ": " . $value . "\r\n";

    }

    // Add final newline to separate headers from the body
    $headerString .= "\r\n";

    // Generate the full HTTP request string
    $requestString = strtoupper($method) . " " . $endpoint . " " . $httpVersion . "\r\n" .
                     $headerString;

    return $requestString;
}

if (!function_exists('get_class_method_details')) {
    /**
     * Get details of a class and method where the current code is executed.
     *
     * @param object $object Instance of the class.
     * @return array Details about the class and method.
     */
    function get_class_method_details($object):array {
        if (!is_object($object)) {
            throw new InvalidArgumentException('The provided argument is not an object.');
        }

        $class = get_class($object);
        $method = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2)[1]['function'] ?? null;

        return [
            'class' => $class,
            'method' => $method,
            'declaring_class' => (new ReflectionMethod($object, $method))->getDeclaringClass()->getName() ?? null,
            'defined_on_line' => (new ReflectionMethod($object, $method))->getStartLine() ?? null,
        ];
    }
}
