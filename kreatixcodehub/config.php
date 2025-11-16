<?php
// Oturum başlat
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Site Ayarları
define('SITE_NAME', 'KreatixCode');
define('SITE_URL', 'http://localhost/kreatixcode');
define('DATA_FILE', __DIR__ . '/data/snippets.json');

// JSON dosyasını oku
function readJSON() {
    if (!file_exists(DATA_FILE)) {
        // Dosya yoksa boş array döndür
        return [];
    }
    $json = file_get_contents(DATA_FILE);
    $data = json_decode($json, true);
    return $data ?? [];
}

// JSON dosyasına yaz
function writeJSON($data) {
    // data klasörü yoksa oluştur
    $dir = dirname(DATA_FILE);
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents(DATA_FILE, $json);
}

// Güvenli HTML çıktısı
function safe($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// Tarih formatla
function formatDate($date) {
    $timestamp = strtotime($date);
    return date('d.m.Y', $timestamp);
}

// Yeni snippet ID oluştur
function generateSnippetId() {
    $snippets = readJSON();
    if (empty($snippets)) {
        return 1;
    }
    $ids = array_column($snippets, 'id');
    return max($ids) + 1;
}

// Snippet ekle
function addSnippet($title, $author, $language, $code) {
    $snippets = readJSON();
    
    $newSnippet = [
        'id' => generateSnippetId(),
        'title' => $title,
        'author' => $author,
        'language' => $language,
        'code' => $code,
        'likes' => 0,
        'views' => 0,
        'date' => date('Y-m-d')
    ];
    
    $snippets[] = $newSnippet;
    writeJSON($snippets);
    
    return $newSnippet;
}

// Snippet beğen
function likeSnippet($snippetId) {
    $snippets = readJSON();
    
    foreach ($snippets as &$snippet) {
        if ($snippet['id'] == $snippetId) {
            $snippet['likes']++;
            writeJSON($snippets);
            return $snippet['likes'];
        }
    }
    
    return false;
}

// Snippet görüntüleme sayısını artır
function incrementViews($snippetId) {
    $snippets = readJSON();
    
    foreach ($snippets as &$snippet) {
        if ($snippet['id'] == $snippetId) {
            $snippet['views']++;
            writeJSON($snippets);
            return true;
        }
    }
    
    return false;
}

// Snippet getir (ID'ye göre)
function getSnippet($snippetId) {
    $snippets = readJSON();
    
    foreach ($snippets as $snippet) {
        if ($snippet['id'] == $snippetId) {
            return $snippet;
        }
    }
    
    return null;
}

// Dile göre snippet'leri getir
function getSnippetsByLanguage($language) {
    $snippets = readJSON();
    
    return array_filter($snippets, function($snippet) use ($language) {
        return $snippet['language'] === $language;
    });
}

// Arama yap
function searchSnippets($query) {
    $snippets = readJSON();
    $query = strtolower($query);
    
    return array_filter($snippets, function($snippet) use ($query) {
        return stripos($snippet['title'], $query) !== false ||
               stripos($snippet['code'], $query) !== false ||
               stripos($snippet['language'], $query) !== false ||
               stripos($snippet['author'], $query) !== false;
    });
}

// En çok beğenilenleri getir
function getTopSnippets($limit = 10) {
    $snippets = readJSON();
    
    usort($snippets, function($a, $b) {
        return $b['likes'] - $a['likes'];
    });
    
    return array_slice($snippets, 0, $limit);
}

// En yeni snippet'leri getir
function getLatestSnippets($limit = 10) {
    $snippets = readJSON();
    
    usort($snippets, function($a, $b) {
        return strtotime($b['date']) - strtotime($a['date']);
    });
    
    return array_slice($snippets, 0, $limit);
}
?>