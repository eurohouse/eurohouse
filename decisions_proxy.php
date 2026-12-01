<?php
function loadAllEnvFiles(string $baseDir): array {
    $variables = [];
    if (!is_dir($baseDir)) {
        error_log('Warning: Base directory not found at ' . $baseDir);
        return $variables;
    }
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($baseDir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($iterator as $file) {
        if ($file->getFilename() === '.env' && $file->isFile()) {
            $lines = file($file->getPathname(), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '' || strpos($line, '#') === 0 || strpos($line, '=') === false) continue;
                list($name, $value) = explode('=', $line, 2);
                $name = trim($name);
                $value = trim($value);
                if (stripos($name, 'export ') === 0) {
                    $name = substr($name, 7);
                    $name = trim($name);
                }
                if ((substr($value, 0, 1) === '"' && substr($value, -1) === '"') ||
                    (substr($value, 0, 1) === "'" && substr($value, -1) === "'")) {
                    $value = substr($value, 1, -1);
                }
                putenv("$name=$value");
                $variables[$name] = $value;
            }
        }
    }
    $_ENV = array_replace($_ENV, $variables);
    $_SERVER = array_replace($_SERVER, $variables);
    return $variables;
}

$allEnvVars = loadAllEnvFiles(__DIR__);

if (function_exists('opcache_invalidate')) {
    opcache_invalidate(__FILE__, true);
}

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (json_last_error() !== JSON_ERROR_NONE || !is_array($input) || !isset($input['endpoint'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input']);
    exit;
}

$endpoint = trim((string)($input['endpoint'] ?? ''));
if ($endpoint === '' || !preg_match('/^[A-Za-z0-9_\/\-:.]+$/', $endpoint)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid endpoint format']);
    exit;
}

$model = trim((string)($input['model'] ?? ''));
if ($model === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required field: model']);
    exit;
}

$rawInput = $input['input'] ?? '';
$query = is_string($rawInput) ? trim($rawInput) : '';
if ($query === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required field: input']);
    exit;
}

// Options: plain strings, or objects {text: ..., description: ...}.
$options = [];
if (is_array($input['options'] ?? null)) {
    foreach ($input['options'] as $v) {
        if (is_string($v) && trim($v) !== '') {
            $options[] = ['name' => trim($v), 'description' => trim($v)];
        } elseif (is_array($v)) {
            $name = trim((string)($v['text'] ?? $v['name'] ?? $v['option'] ?? ''));
            if ($name !== '') {
                $desc = trim((string)($v['description'] ?? $v['desc'] ?? $name));
                $options[] = ['name' => $name, 'description' => $desc];
            }
        }
    }
}

$apiBase = rtrim($allEnvVars['AI_API_BASE_URL'] ?? getenv('AI_API_BASE_URL') ?? '', '/');
if (!$apiBase) {
    http_response_code(500);
    echo json_encode(['error' => 'Server misconfigured: missing AI_API_BASE_URL']);
    error_log('AI_API_BASE_URL not set');
    exit;
}

$apiKey = $allEnvVars['AI_API_KEY'] ?? getenv('AI_API_KEY');
if (!$apiKey) {
    http_response_code(500);
    echo json_encode(['error' => 'Server misconfigured: missing AI_API_KEY']);
    error_log('AI_API_KEY not set');
    exit;
}

$apiUrl = $apiBase . '/' . ltrim($endpoint, '/');

// Build the question structure.
// 'choice' = pick one option ('criteria' is required: {"option": "description"}).
// 'noul'   = free-text answer (no options).
if (count($options) > 0) {
    $criteria = [];
    foreach ($options as $opt) {
        $criteria[$opt['name']] = $opt['description'];
    }
    $question = [
        'type'         => 'choice',
        'instructions' => 'Analyze the state and pick exactly one option from the criteria list. Reply with the chosen option name only.',
        'criteria'     => $criteria,
    ];
} else {
    $question = [
        'type'         => 'noul',
        'instructions' => 'Analyze the state and provide a decision. Reply briefly and to the point.',
    ];
}

$payloadArr = [
    'model' => $model,
    'state' => $query,
    'questions' => [
        'decision' => $question,
    ],
];
$payload = json_encode($payloadArr, JSON_UNESCAPED_UNICODE);

$headers = [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $apiKey,
    'HTTP-Referer: ' . ($_SERVER['HTTP_REFERER'] ?? ''),
    'X-Title: Eurohouse UX/UI',
    'Content-Length: ' . strlen($payload),
];

$optionsCtx = [
    'http' => [
        'method' => 'POST',
        'header' => implode("\r\n", $headers),
        'content' => $payload,
        'ignore_errors' => true,
        'protocol_version' => 1.1,
    ],
];

$result = @file_get_contents($apiUrl, false, stream_context_create($optionsCtx));
$headersResp = $http_response_header ?? [];
$httpCode = 500;

foreach ($headersResp as $header) {
    if (stripos($header, 'HTTP/') === 0) {
        $parts = explode(' ', $header, 3);
        if (count($parts) >= 2 && is_numeric($parts[1])) {
            $httpCode = (int)$parts[1];
            break;
        }
    }
}

error_log('[decisions] URL: ' . $apiUrl . ' | HTTP ' . $httpCode . ' | body: ' . substr((string)$result, 0, 1000));

if ($result === false) {
    $error = error_get_last();
    http_response_code(502);
    echo json_encode([
        'error' => 'Upstream request failed',
        'details' => $error ? ($error['message'] ?? 'Unknown error') : 'Unknown error',
    ]);
    exit;
}

if ($httpCode < 200 || $httpCode >= 300) {
    http_response_code($httpCode);
    echo ($result !== '' && $result !== null)
        ? $result
        : json_encode(['error' => 'Upstream returned HTTP ' . $httpCode . ' with empty body', 'url' => $apiUrl]);
    exit;
}

$data = json_decode($result, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(502);
    echo json_encode(['error' => 'Invalid JSON from upstream']);
    exit;
}

function parseDecisionReply(array $data): array {
    // Priority 1: direct string answers
    if (isset($data['decision']) && is_string($data['decision'])) {
        return [
            'decision' => $data['decision'],
            'confidence' => isset($data['confidence']) ? (float)$data['confidence'] : null,
            'reasoning' => $data['reasoning'] ?? '',
        ];
    }
    if (isset($data['text']) && is_string($data['text'])) {
        return [
            'decision' => $data['text'],
            'confidence' => isset($data['confidence']) ? (float)$data['confidence'] : null,
            'reasoning' => $data['reasoning'] ?? '',
        ];
    }

    // Priority 2: structured decision object
    if (isset($data['decision']) && is_array($data['decision'])) {
        $dec = $data['decision'];
        if (isset($dec['type'])) {
            if ($dec['type'] === 'choice' && isset($dec['selected'])) {
                return [
                    'decision' => (string)$dec['selected'],
                    'confidence' => null,
                    'reasoning' => '',
                ];
            }
            if ($dec['type'] === 'noul') {
                // For "noul" we expect free text. Check common text fields first.
                if (isset($dec['text']) && is_string($dec['text'])) {
                    return [
                        'decision' => $dec['text'],
                        'confidence' => null,
                        'reasoning' => '',
                    ];
                }
                if (isset($dec['answer']) && is_string($dec['answer'])) {
                    return [
                        'decision' => $dec['answer'],
                        'confidence' => null,
                        'reasoning' => '',
                    ];
                }
                // If the model still returns something like {"type":"noul","noul":0.522...},
                // convert it to a string and note the issue in reasoning.
                $value = $dec['noul'] ?? reset($dec);
                return [
                    'decision' => (string)$value,
                    'confidence' => null,
                    'reasoning' => 'Model returned a numeric value for type=noul. Check the prompt instructions.',
                ];
            }
            // Unexpected structure
            return [
                'decision' => json_encode($dec, JSON_UNESCAPED_UNICODE),
                'confidence' => null,
                'reasoning' => '',
            ];
        }
        return [
            'decision' => json_encode($dec, JSON_UNESCAPED_UNICODE),
            'confidence' => null,
            'reasoning' => '',
        ];
    }

    // Priority 3: other common patterns
    if (isset($data['answers']) && is_string($data['answers'])) {
        return [
            'decision' => $data['answers'],
            'confidence' => isset($data['confidence']) ? (float)$data['confidence'] : null,
            'reasoning' => $data['reasoning'] ?? '',
        ];
    }
    if (isset($data['results']) && is_string($data['results'])) {
        return [
            'decision' => $data['results'],
            'confidence' => null,
            'reasoning' => $data['reasoning'] ?? '',
        ];
    }
    if (isset($data['state']) && !isset($data['decision'])) {
        return [
            'decision' => is_string($data['state']) ? $data['state'] : json_encode($data['state'], JSON_UNESCAPED_UNICODE),
            'confidence' => null,
            'reasoning' => '',
        ];
    }

    // Fallback
    return [
        'decision' => ($data['text'] ?? json_encode($data, JSON_UNESCAPED_UNICODE)),
        'confidence' => null,
        'reasoning' => '',
    ];
}

$parsed = parseDecisionReply($data);

echo json_encode([
    'decision' => $parsed['decision'],
    'reasoning' => $parsed['reasoning'],
    'confidence' => $parsed['confidence'],
    'raw' => $data,
], JSON_UNESCAPED_UNICODE);

exit;
