<?php
header('Content-Type: application/json; charset=utf-8');

function respond($status, $payload) {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function char_length($text) {
    return function_exists('mb_strlen') ? mb_strlen($text, 'UTF-8') : strlen($text);
}

function entropy_score($text) {
    $chars = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);
    if (!$chars || count($chars) === 0) return 0.0;
    $counts = array_count_values($chars);
    $length = count($chars);
    $entropy = 0.0;
    foreach ($counts as $count) {
        $p = $count / $length;
        $entropy -= $p * log($p, 2);
    }
    return $entropy;
}

function extract_url_features($url) {
    $lower = strtolower($url);
    $length = char_length($url);
    $safeLength = max($length, 1);

    $numDigits = preg_match_all('/[0-9]/', $url);
    $numDots = substr_count($url, '.');
    $numHyphens = substr_count($url, '-');
    $hasHttps = (strpos($lower, 'https') === 0) ? 1 : 0;
    $hasLoginWord = preg_match('/login|verify|secure|account|update/i', $url) ? 1 : 0;
    $specialCount = preg_match_all('/[^A-Za-z0-9]/u', $url);

    $parseTarget = (strpos($url, '://') === false) ? 'http://' . $url : $url;
    $parts = @parse_url($parseTarget);
    $host = strtolower($parts['host'] ?? '');
    $path = $parts['path'] ?? '';

    $isIp = preg_match('/^[0-9]{1,3}(\.[0-9]{1,3}){3}$/', $host) ? 1 : 0;
    $labels = ($host !== '') ? explode('.', $host) : [];
    $subdomainDepth = $isIp ? 0 : max(count($labels) - 2, 0);

    return [
        'url_length' => $length,
        'has_https' => $hasHttps,
        'has_login_word' => $hasLoginWord,
        'num_dots' => $numDots,
        'num_digits' => $numDigits,
        'log_url_length' => log(1 + $length),
        'log_num_digits' => log(1 + $numDigits),
        'digit_ratio' => $numDigits / $safeLength,
        'special_ratio' => $specialCount / $safeLength,
        'num_hyphens' => $numHyphens,
        'subdomain_depth' => $subdomainDepth,
        'path_length' => char_length($path),
        'has_ip' => $isIp,
        'entropy' => entropy_score($url)
    ];
}

function load_json_model($file, $missingMessage) {
    $path = __DIR__ . DIRECTORY_SEPARATOR . $file;
    if (!file_exists($path)) {
        respond(500, ['success' => false, 'error' => $missingMessage]);
    }
    $data = json_decode(file_get_contents($path), true);
    if (!$data) {
        respond(500, ['success' => false, 'error' => $file . ' is invalid. Export it again from the notebook.']);
    }
    return $data;
}

function predict_lr($features) {
    $model = load_json_model('lr_model.json', 'The Logistic Regression model file (lr_model.json) is missing. Export it from your notebook and put it in the PhishGuard folder.');
    if (empty($model['features']) || empty($model['means']) || empty($model['scales']) || empty($model['coefficients'])) {
        respond(500, ['success' => false, 'error' => 'lr_model.json is invalid. Export it again from the notebook.']);
    }

    $score = (float)$model['intercept'];
    foreach ($model['features'] as $i => $name) {
        if (!array_key_exists($name, $features) || !isset($model['means'][$i], $model['scales'][$i], $model['coefficients'][$i])) {
            respond(500, ['success' => false, 'error' => 'The model feature configuration is incomplete.']);
        }
        $scale = (float)$model['scales'][$i];
        if ($scale == 0.0) $scale = 1.0;
        $standardized = ($features[$name] - (float)$model['means'][$i]) / $scale;
        $score += $standardized * (float)$model['coefficients'][$i];
    }

    // Numerically stable sigmoid
    if ($score >= 0) {
        $probability = 1.0 / (1.0 + exp(-$score));
    } else {
        $e = exp($score);
        $probability = $e / (1.0 + $e);
    }
    return [$probability, (float)$model['threshold']];
}

function predict_knn($features) {
    $knn = load_json_model('knn_model.json', 'The KNN model file (knn_model.json) is missing. Export it from your notebook and put it in the PhishGuard folder.');
    if (empty($knn['features']) || empty($knn['rows']) || empty($knn['k'])) {
        respond(500, ['success' => false, 'error' => 'knn_model.json is invalid. Export it again from the notebook.']);
    }

    $names = $knn['features'];
    $nf = count($names);
    $k = (int)$knn['k'];

    $query = [];
    foreach ($names as $n) {
        if (!array_key_exists($n, $features)) {
            respond(500, ['success' => false, 'error' => 'The KNN feature configuration is incomplete.']);
        }
        $query[] = $features[$n];
    }

    // Squared Euclidean distance to every stored (unique) training row
    $dists = [];
    foreach ($knn['rows'] as $idx => $row) {
        $d = 0.0;
        for ($j = 0; $j < $nf; $j++) {
            $diff = $row[$j] - $query[$j];
            $d += $diff * $diff;
        }
        $dists[$idx] = $d;
    }
    asort($dists);

    // Each stored row stands for (benign + phish) identical training URLs
    $need = $k;
    $phishVotes = 0.0;
    foreach ($dists as $idx => $d) {
        $row = $knn['rows'][$idx];
        $benign = $row[$nf];
        $phish = $row[$nf + 1];
        $total = $benign + $phish;
        if ($total <= 0) continue;
        $take = min($need, $total);
        $phishVotes += $take * ($phish / $total);
        $need -= $take;
        if ($need <= 0) break;
    }

    return [$phishVotes / $k, 0.5, $k];
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['success' => false, 'error' => 'Use the URL checker form to submit a URL.']);
}

$body = json_decode(file_get_contents('php://input'), true);
$url = trim($body['url'] ?? '');
$modelChoice = strtolower(trim($body['model'] ?? 'lr'));
if (!in_array($modelChoice, ['lr', 'knn'], true)) $modelChoice = 'lr';

if ($url === '') respond(400, ['success' => false, 'error' => 'Please enter a URL.']);
if (strlen($url) > 2048) respond(400, ['success' => false, 'error' => 'Please enter a URL shorter than 2,048 characters.']);
if (preg_match('/[\x00-\x1F\x7F]/', $url)) respond(400, ['success' => false, 'error' => 'The URL contains invalid control characters.']);

$features = extract_url_features($url);

if ($modelChoice === 'knn') {
    [$probability, $threshold, $k] = predict_knn($features);
    $modelLabel = 'KNN';
} else {
    [$probability, $threshold] = predict_lr($features);
    $k = null;
    $modelLabel = 'Logistic Regression';
}

respond(200, [
    'success' => true,
    'url' => $url,
    'model' => $modelChoice,
    'model_label' => $modelLabel,
    'k' => $k,
    'prediction' => ($probability >= $threshold) ? 'phishing' : 'benign',
    'phishing_probability' => round($probability * 100, 1),
    'threshold' => round($threshold * 100, 1)
]);
?>
