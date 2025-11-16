<?php
session_start();
header('Content-Type: application/json');

// CSRF token kontrolü
$headers = getallheaders();
if (!isset($headers['X-CSRF-Token']) || $headers['X-CSRF-Token'] !== $_SESSION['csrftoken']) {
    echo json_encode(['success' => false, 'message' => 'CSRF doğrulaması başarısız!']);
    exit;
}

// Kullanıcı giriş kontrolü
if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'message' => 'Giriş yapmalısınız!']);
    exit;
}

// İstek verisi
$data = json_decode(file_get_contents('php://input'), true);
$snippetId = $data['id'] ?? null;

if (!$snippetId) {
    echo json_encode(['success' => false, 'message' => 'Geçersiz istek']);
    exit;
}

// snippets.json dosyasını oku
$snippetsFile = 'snippets.json';
if (!file_exists($snippetsFile)) {
    echo json_encode(['success' => false, 'message' => 'Veri dosyası bulunamadı']);
    exit;
}

$snippets = json_decode(file_get_contents($snippetsFile), true);
$found = false;

foreach ($snippets as &$snippet) {
    if ($snippet['id'] == $snippetId) {
        // Kullanıcı zaten beğenmiş mi?
        $likesList = $snippet['liked_users'] ?? [];
        if (in_array($_SESSION['user']['username'], $likesList)) {
            echo json_encode(['success' => false, 'message' => 'Bu kodu zaten beğendiniz!']);
            exit;
        }
        // Beğeni ekle
        $snippet['likes'] = ($snippet['likes'] ?? 0) + 1;
        $likesList[] = $_SESSION['user']['username'];
        $snippet['liked_users'] = $likesList;
        $found = true;
        break;
    }
}

if (!$found) {
    echo json_encode(['success' => false, 'message' => 'Snippet bulunamadı']);
    exit;
}

// snippets.json dosyasını güncelle
file_put_contents($snippetsFile, json_encode($snippets, JSON_PRETTY_PRINT));

echo json_encode(['success' => true, 'likes' => $snippet['likes']]);
