<?php
require_once 'config.php';

// JSON response header
header('Content-Type: application/json; charset=utf-8');

// CORS (gerekirse)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// İstek metodunu al
$method = $_SERVER['REQUEST_METHOD'];
$action = $_REQUEST['action'] ?? '';

// Response fonksiyonu
function sendResponse($success, $data = [], $message = '') {
    echo json_encode([
        'success' => $success,
        'data' => $data,
        'message' => $message
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    switch ($action) {
        // Tüm snippet'leri getir
        case 'get_all':
            $snippets = readJSON();
            sendResponse(true, $snippets);
            break;
        
        // ID'ye göre snippet getir
        case 'get_snippet':
            $id = intval($_GET['id'] ?? 0);
            $snippet = getSnippet($id);
            
            if ($snippet) {
                incrementViews($id);
                sendResponse(true, $snippet);
            } else {
                sendResponse(false, [], 'Snippet bulunamadı');
            }
            break;
        
        // Dile göre snippet'leri getir
        case 'get_by_language':
            $language = $_GET['language'] ?? '';
            
            if (empty($language)) {
                sendResponse(false, [], 'Dil belirtilmedi');
            }
            
            $snippets = getSnippetsByLanguage($language);
            sendResponse(true, array_values($snippets));
            break;
        
        // Arama yap
        case 'search':
            $query = $_GET['q'] ?? $_GET['query'] ?? '';
            
            if (empty($query)) {
                sendResponse(false, [], 'Arama sorgusu belirtilmedi');
            }
            
            $results = searchSnippets($query);
            sendResponse(true, array_values($results));
            break;
        
        // En çok beğenilenleri getir
        case 'get_top':
            $limit = intval($_GET['limit'] ?? 10);
            $snippets = getTopSnippets($limit);
            sendResponse(true, $snippets);
            break;
        
        // En yenileri getir
        case 'get_latest':
            $limit = intval($_GET['limit'] ?? 10);
            $snippets = getLatestSnippets($limit);
            sendResponse(true, $snippets);
            break;
        
        // Yeni snippet ekle
        case 'add_snippet':
            if ($method !== 'POST') {
                sendResponse(false, [], 'Geçersiz istek metodu');
            }
            
            $title = $_POST['title'] ?? '';
            $author = $_POST['author'] ?? 'Anonim';
            $language = $_POST['language'] ?? 'javascript';
            $code = $_POST['code'] ?? '';
            
            // Validasyon
            if (empty($title)) {
                sendResponse(false, [], 'Başlık gerekli');
            }
            
            if (empty($code)) {
                sendResponse(false, [], 'Kod gerekli');
            }
            
            $snippet = addSnippet($title, $author, $language, $code);
            sendResponse(true, $snippet, 'Snippet başarıyla eklendi');
            break;
        
        // Snippet beğen
        case 'toggle_like':
        case 'like':
            if ($method !== 'POST') {
                sendResponse(false, [], 'Geçersiz istek metodu');
            }
            
            $id = intval($_POST['id'] ?? 0);
            
            if ($id <= 0) {
                sendResponse(false, [], 'Geçersiz snippet ID');
            }
            
            $likes = likeSnippet($id);
            
            if ($likes !== false) {
                sendResponse(true, ['id' => $id, 'likes' => $likes], 'Beğenildi');
            } else {
                sendResponse(false, [], 'Snippet bulunamadı');
            }
            break;
        
        // Görüntülenme sayısını artır
        case 'increment_views':
            $id = intval($_POST['id'] ?? $_GET['id'] ?? 0);
            
            if ($id <= 0) {
                sendResponse(false, [], 'Geçersiz snippet ID');
            }
            
            $result = incrementViews($id);
            
            if ($result) {
                sendResponse(true, ['id' => $id]);
            } else {
                sendResponse(false, [], 'Snippet bulunamadı');
            }
            break;
        
        // İstatistikler
        case 'get_stats':
            $snippets = readJSON();
            
            $stats = [
                'total_snippets' => count($snippets),
                'total_likes' => array_sum(array_column($snippets, 'likes')),
                'total_views' => array_sum(array_column($snippets, 'views')),
                'languages' => count(array_unique(array_column($snippets, 'language'))),
                'top_language' => '',
                'latest_snippet' => null
            ];
            
            // En popüler dil
            if (!empty($snippets)) {
                $languageCounts = [];
                foreach ($snippets as $snippet) {
                    $lang = $snippet['language'];
                    $languageCounts[$lang] = ($languageCounts[$lang] ?? 0) + 1;
                }
                arsort($languageCounts);
                $stats['top_language'] = key($languageCounts);
                
                // En son eklenen
                usort($snippets, function($a, $b) {
                    return strtotime($b['date']) - strtotime($a['date']);
                });
                $stats['latest_snippet'] = $snippets[0];
            }
            
            sendResponse(true, $stats);
            break;
        
        // Varsayılan - desteklenmeyen action
        default:
            sendResponse(false, [], 'Geçersiz action parametresi');
    }
    
} catch (Exception $e) {
    sendResponse(false, [], 'Hata: ' . $e->getMessage());
}
?>