<?php
session_start();

// JSON dosyasını oku
function readJSON() {
    $file = 'snippets.json';
    if (!file_exists($file)) {
        return [];
    }
    $json = file_get_contents($file);
    $data = json_decode($json, true);
    return $data ?? [];
}

function safe($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function formatDate($date) {
    $timestamp = strtotime($date);
    return date('d.m.Y', $timestamp);
}

$snippets = readJSON();

usort($snippets, function($a, $b) {
    return ($b['likes'] ?? 0) - ($a['likes'] ?? 0);
});

$totalSnippets = count($snippets);
$totalLikes = array_sum(array_column($snippets, 'likes'));
$totalViews = array_sum(array_column($snippets, 'views'));
$uniqueLanguages = count(array_unique(array_column($snippets, 'language')));

$topSnippets = array_slice($snippets, 0, 9);

$languageCounts = [];
foreach ($snippets as $snippet) {
    $lang = $snippet['language'] ?? 'unknown';
    if (!isset($languageCounts[$lang])) {
        $languageCounts[$lang] = 0;
    }
    $languageCounts[$lang]++;
}
arsort($languageCounts);
$topLanguages = array_slice($languageCounts, 0, 5, true);

$weekAgo = date('Y-m-d', strtotime('-7 days'));
$trendingSnippets = array_filter($snippets, function($s) use ($weekAgo) {
    return ($s['date'] ?? '') >= $weekAgo;
});
usort($trendingSnippets, function($a, $b) {
    return ($b['likes'] ?? 0) - ($a['likes'] ?? 0);
});
$trendingSnippets = array_slice($trendingSnippets, 0, 6);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Keşfet - KreatixCode</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/atom-one-dark.min.css">
<style>
    *{margin:0;padding:0;box-sizing:border-box;}
    :root{
        --primary:#6366f1; --secondary:#8b5cf6; --background:#0f172a; --surface:#1e293b; --card:#334155; --text:#f1f5f9; --text-secondary:#cbd5e1; --border:#475569; --success:#10b981; --danger:#ef4444;
    }
    body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif; background:var(--background); color:var(--text);}
    .container{max-width:1200px;margin:0 auto;padding:0 20px;}
    .header{background:var(--surface);border-bottom:2px solid var(--border);padding:1rem 0;position:sticky;top:0;z-index:100;}
    .nav-wrapper{display:flex;justify-content:space-between;align-items:center;}
    .logo{display:flex;align-items:center;gap:10px;font-size:1.5rem;font-weight:bold;text-decoration:none;color:var(--text);}
    .logo-icon{color:var(--primary);font-size:2rem;}
    .logo-text{background:linear-gradient(135deg,var(--primary),var(--secondary));-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;}
    .nav{display:flex;gap:1rem;align-items:center;}
    .nav-left{display:flex;gap:1.5rem;}
    .nav-right{display:flex;gap:0.8rem;margin-left:2rem;align-items:center;}
    .nav-link{color:var(--text-secondary);text-decoration:none;padding:0.5rem 1rem;border-radius:8px;transition:all 0.3s;}
    .nav-link:hover{color:var(--primary);background:rgba(99,102,241,0.1);}
    .nav-link.active{color:var(--primary);background:rgba(99,102,241,0.15);}
    .btn-primary{background:linear-gradient(135deg,var(--primary),var(--secondary));color:white;padding:0.7rem 1.5rem;border:none;border-radius:8px;cursor:pointer;font-weight:600;text-decoration:none;display:inline-block;}
    .btn-outline{background:transparent;color:var(--primary);padding:0.7rem 1.5rem;border:2px solid var(--primary);border-radius:8px;text-decoration:none;font-weight:600;}
    .btn-outline:hover{background:var(--primary);color:white;}
    .user-name{color:var(--text-secondary);padding:0.5rem 1rem;}
    .discover-hero{text-align:center;padding:3rem 0 2rem;background:linear-gradient(135deg,rgba(99,102,241,0.1),rgba(139,92,246,0.1));border-radius:16px;margin-bottom:3rem;}
    .discover-title{font-size:2.8rem;margin-bottom:1rem;background:linear-gradient(135deg,var(--primary),var(--secondary));-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;}
    .discover-subtitle{font-size:1.2rem;color:var(--text-secondary);}
    .stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:1.5rem;margin:3rem 0;}
    .stat-card{background:var(--surface);border:2px solid var(--border);border-radius:16px;padding:2rem;text-align:center;transition:all 0.3s;position:relative;}
    .stat-card::before{content:'';position:absolute;top:0;left:0;width:100%;height:4px;background:linear-gradient(90deg,var(--primary),var(--secondary));}
    .stat-card:hover{transform:translateY(-5px);border-color:var(--primary);box-shadow:0 10px 30px rgba(99,102,241,0.2);}
    .stat-icon{font-size:2.5rem;margin-bottom:1rem;}
    .stat-number{font-size:2.5rem;font-weight:bold;color:var(--primary);margin-bottom:0.5rem;}
    .stat-label{color:var(--text-secondary);}
    .section{margin:4rem 0;}
    .section-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem;}
    .section-title{font-size:2rem;color:var(--text);}
    .view-all-btn{color:var(--primary);text-decoration:none;font-weight:600;padding:0.5rem 1rem;border-radius:8px;}
    .view-all-btn:hover{background:rgba(99,102,241,0.1);}
    .snippets-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(350px,1fr));gap:2rem;margin:3rem 0;}
    .snippet-card{background:var(--surface);border:2px solid var(--border);border-radius:16px;padding:1.5rem;transition:all 0.3s;}
    .snippet-card:hover{transform:translateY(-5px);box-shadow:0 15px 35px rgba(0,0,0,0.3);border-color:var(--primary);}
    .snippet-header{display:flex;justify-content:space-between;align-items:start;margin-bottom:1rem;}
    .snippet-title{font-size:1.3rem;flex:1;}
    .language-badge{padding:0.3rem 0.8rem;border-radius:20px;font-size:0.75rem;font-weight:700;text-transform:uppercase;}
    .language-javascript{background:rgba(247,223,30,0.2);color:#f7df1e;}
    .language-php{background:rgba(119,123,180,0.2);color:#777bb4;}
    .language-python{background:rgba(55,118,171,0.2);color:#3776ab;}
    .language-java{background:rgba(237,115,58,0.2);color:#ed733a;}
    .language-css{background:rgba(38,77,228,0.2);color:#264de4;}
    .language-html{background:rgba(227,79,38,0.2);color:#e34f26;}
    .snippet-meta{display:flex;gap:1rem;margin-bottom:1rem;color:var(--text-secondary);font-size:0.9rem;}
    .snippet-card pre{background:var(--background);border-radius:8px;padding:1rem;overflow-x:auto;max-height:300px;margin:1rem 0;}
    .snippet-card code{font-family:'Courier New',monospace;font-size:0.9rem;}
    .snippet-footer{display:flex;gap:1rem;margin-top:1rem;}
    .like-btn,.copy-btn{flex:1;padding:0.7rem;border:2px solid var(--border);background:var(--card);color:var(--text);border-radius:8px;cursor:pointer;font-weight:600;transition:all 0.3s;}
    .like-btn:hover{border-color:var(--danger);background:rgba(239,68,68,0.1);}
    .copy-btn:hover{border-color:var(--success);background:rgba(16,185,129,0.1);}
    .footer{background:var(--surface);border-top:2px solid var(--border);padding:2rem 0;margin-top:5rem;text-align:center;color:var(--text-secondary);}
    .toast{position:fixed;bottom:2rem;right:2rem;background:var(--success);color:white;padding:1rem 1.5rem;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,0.3);z-index:1000;display:none;}
    @keyframes slideOut{from{transform:translateX(0);opacity:1;}to{transform:translateX(400px);opacity:0;}}
    @media(max-width:768px){.snippets-grid{grid-template-columns:1fr;} .nav-wrapper{flex-direction:column;gap:1rem;}}
</style>
</head>
<body>

<header class="header">
    <div class="container">
        <div class="nav-wrapper">
            <a href="index.php" class="logo">
                <span class="logo-icon">{ }</span>
                <span class="logo-text">KreatixCode</span>
            </a>
            <nav class="nav">
                <div class="nav-left">
                    <a class="nav-link" href="index.php">Ana Sayfa</a>
                    <a class="nav-link active" href="discover.php">Keşfet</a>
                    <a class="nav-link" href="<?php echo isset($_SESSION['user']) ? 'add_code.php' : 'login.php'; ?>">+ Yeni Kod</a>
                </div>
                <div class="nav-right">
                    <?php if(isset($_SESSION['user'])): ?>
                        <span class="user-name">👤 <?= safe($_SESSION['user']['username']) ?></span>
                        <a href="logout.php" class="btn-outline">Çıkış Yap</a>
                    <?php else: ?>
                        <a href="kreatixcode/ilanlar.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='ilanlar.php' ? 'active' : '' ?>">İlanlar</a>
                        <a href="login.php" class="btn-outline">Giriş Yap</a>
                        <a href="register.php" class="btn-primary">Üye Ol</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </div>
</header>

<main class="main">
<div class="container">

<!-- Hero -->
<div class="discover-hero">
    <h1 class="discover-title">🔍 Keşfet</h1>
    <p class="discover-subtitle">En popüler kodlar ve trendleri keşfedin</p>
</div>

<!-- İstatistikler -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">📝</div>
        <div class="stat-number"><?= number_format($totalSnippets) ?></div>
        <div class="stat-label">Toplam Kod Snippet</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">❤️</div>
        <div class="stat-number"><?= number_format($totalLikes) ?></div>
        <div class="stat-label">Toplam Beğeni</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">👁️</div>
        <div class="stat-number"><?= number_format($totalViews) ?></div>
        <div class="stat-label">Toplam Görüntülenme</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">💻</div>
        <div class="stat-number"><?= $uniqueLanguages ?></div>
        <div class="stat-label">Programlama Dili</div>
    </div>
</div>

<!-- Trend ve En Çok Beğenilen -->
<?php foreach([['title'=>'Bu Haftanın Trendleri','snippets'=>$trendingSnippets], ['title'=>'En Çok Beğenilen Kodlar','snippets'=>$topSnippets]] as $section): ?>
<?php if(!empty($section['snippets'])): ?>
<div class="section">
    <div class="section-header">
        <h2 class="section-title"><?= $section['title'] ?></h2>
    </div>
    <div class="snippets-grid">
        <?php foreach($section['snippets'] as $snippet):
            $id = $snippet['id'] ?? 0; ?>
            <div class="snippet-card" data-id="<?= $id ?>">
                <div class="snippet-header">
                    <h3 class="snippet-title"><?= safe($snippet['title'] ?? 'Başlıksız') ?></h3>
                    <span class="language-badge language-<?= safe($snippet['language'] ?? 'unknown') ?>"><?= strtoupper(safe($snippet['language'] ?? 'unknown')) ?></span>
                </div>
                <div class="snippet-meta">
                    <span>👤 <?= safe($snippet['author'] ?? 'Anonim') ?></span>
                    <span>📅 <?= formatDate($snippet['date'] ?? date('Y-m-d')) ?></span>
                    <span>👁️ <?= $snippet['views'] ?? 0 ?></span>
                </div>
                <pre><code class="language-<?= safe($snippet['language'] ?? 'text') ?>"><?= safe($snippet['code'] ?? '') ?></code></pre>
                <div class="snippet-footer">
                    <button class="like-btn" onclick="likeSnippet(<?= $id ?>)">❤️ <span class="like-count"><?= $snippet['likes'] ?? 0 ?></span></button>
                    <button class="copy-btn" onclick="copyCode(<?= $id ?>)">📋 Kopyala</button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>
<?php endforeach; ?>

</div>
</main>

<footer class="footer">
    <div class="container">
        <p>&copy; 2025 KreatixCode. Tüm hakları saklıdır.</p>
    </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded',()=>hljs.highlightAll());
function likeSnippet(id){if(id===0)return;const c=document.querySelector(`.snippet-card[data-id="${id}"]`);if(!c)return;const lc=c.querySelector('.like-count');let count=parseInt(lc.textContent);lc.textContent=++count;showToast('Beğenildi! ❤️');}
function copyCode(id){if(id===0)return;const c=document.querySelector(`.snippet-card[data-id="${id}"]`);if(!c)return;const code=c.querySelector('code').textContent;navigator.clipboard.writeText(code).then(()=>showToast('Kod kopyalandı! 📋'));}
function showToast(msg){const t=document.createElement('div');t.className='toast';t.textContent=msg;t.style.display='block';document.body.appendChild(t);setTimeout(()=>{t.style.animation='slideOut 0.3s';setTimeout(()=>t.remove(),300);},3000);}
</script>
</body>
</html>
