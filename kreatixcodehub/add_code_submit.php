<?php
session_start();
header('Content-Type: application/json');

// Kullanıcı giriş kontrolü
if(!isset($_SESSION['user'])){
    echo json_encode(['status'=>'error','msg'=>'Giriş yapmalısınız.']);
    exit;
}

// POST verilerini al
$title = trim($_POST['title'] ?? '');
$language = trim($_POST['language'] ?? '');
$code = trim($_POST['code'] ?? '');

// Validasyon
if(!$title || !$language || !$code){
    echo json_encode(['status'=>'error','msg'=>'Tüm alanları doldurun.']);
    exit;
}

if(strlen($title) < 3){
    echo json_encode(['status'=>'error','msg'=>'Başlık en az 3 karakter olmalı.']);
    exit;
}

if(strlen($code) < 10){
    echo json_encode(['status'=>'error','msg'=>'Kod çok kısa.']);
    exit;
}

// JSON dosyasını oku
$file = 'snippets.json';
$snippets = [];

if(file_exists($file)){
    $json = file_get_contents($file);
    $snippets = json_decode($json, true);
    if(!is_array($snippets)) $snippets = [];
}

// Yeni ID oluştur
$newId = 1;
if(!empty($snippets)){
    $ids = array_column($snippets, 'id');
    $newId = max($ids) + 1;
}

// Yeni snippet oluştur (snippets.json yapısına uygun)
$newSnippet = [
    'id' => $newId,
    'title' => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
    'author' => htmlspecialchars($_SESSION['user']['username'] ?? 'Anonim', ENT_QUOTES, 'UTF-8'),
    'language' => htmlspecialchars($language, ENT_QUOTES, 'UTF-8'),
    'code' => $code, // Kod içeriği olduğu gibi saklanır
    'likes' => 0,
    'views' => 0,
    'date' => date('Y-m-d')
];

// Snippet'i başa ekle (en yeni önce)
array_unshift($snippets, $newSnippet);

// JSON dosyasına yaz
$jsonData = json_encode($snippets, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

if(file_put_contents($file, $jsonData)){
    echo json_encode([
        'status' => 'success',
        'msg' => 'Kod başarıyla paylaşıldı!',
        'snippet' => $newSnippet
    ]);
} else {
    echo json_encode(['status'=>'error','msg'=>'Dosyaya yazılamadı. İzin kontrolü yapın.']);
}
?>