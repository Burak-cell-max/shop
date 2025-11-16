<?php
session_start();
// CSRF token oluştur
if (!isset($_SESSION['csrftoken'])) {
    $_SESSION['csrftoken'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>KREATIXCODEHUB - Kod Paylaşım Platformu</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/atom-one-dark.min.css">
<style>
/* CSS aynı */
*{margin:0;padding:0;box-sizing:border-box;}
:root{--primary:#6366f1;--primary-dark:#4f46e5;--secondary:#8b5cf6;--background:#0f172a;--surface:#1e293b;--card:#334155;--text:#f1f5f9;--text-secondary:#cbd5e1;--success:#10b981;--danger:#ef4444;--warning:#f59e0b;}
body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:var(--background);color:var(--text);line-height:1.6;min-height:100vh;}
.container{max-width:1200px;margin:0 auto;padding:0 20px;}
.header{background:var(--surface);border-bottom:2px solid var(--border);padding:1rem 0;position:sticky;top:0;z-index:100;}
.nav-wrapper{display:flex;justify-content:space-between;align-items:center;}
.logo{display:flex;align-items:center;gap:10px;font-size:1.5rem;font-weight:bold;text-decoration:none;}
.logo-icon{color:var(--primary);font-size:2rem;}
.logo-text{background:linear-gradient(135deg,var(--primary),var(--secondary));-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;}
.nav{display:flex;gap:1rem;align-items:center;}
.nav-left{display:flex;gap:1.5rem;}
.nav-right{display:flex;gap:0.8rem;margin-left:2rem;align-items:center;}
.nav-link{color:var(--text-secondary);text-decoration:none;padding:0.5rem 1rem;border-radius:8px;transition:all 0.3s;cursor:pointer;}
.nav-link:hover{color:var(--primary);background:rgba(99,102,241,0.1);}
.nav-link.active{color:var(--primary);background:rgba(99,102,241,0.15);}
.user-name{color:var(--text-secondary);padding:0.5rem 1rem;font-weight:500;}
.btn-primary{background:linear-gradient(135deg,var(--primary),var(--secondary));color:white;padding:0.7rem 1.5rem;border:none;border-radius:8px;cursor:pointer;font-weight:600;transition:all 0.3s;text-decoration:none;display:inline-block;}
.btn-primary:hover{transform:translateY(-2px);box-shadow:0 10px 25px rgba(99,102,241,0.3);}
.btn-outline{background:transparent;color:var(--primary);padding:0.7rem 1.5rem;border:2px solid var(--primary);border-radius:8px;cursor:pointer;font-weight:600;transition:all 0.3s;text-decoration:none;display:inline-block;}
.btn-outline:hover{background:var(--primary);color:white;}
.hero{text-align:center;padding:4rem 0 3rem;}
.hero-title{font-size:3rem;margin-bottom:1rem;background:linear-gradient(135deg,var(--primary),var(--secondary));-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;}
.hero-subtitle{font-size:1.3rem;color:var(--text-secondary);margin-bottom:2rem;}
.search-box{max-width:600px;margin:0 auto;display:flex;gap:10px;}
.search-input{flex:1;padding:1rem 1.5rem;background:var(--surface);border:2px solid var(--border);border-radius:12px;color:var(--text);font-size:1rem;transition:all 0.3s;}
.search-input:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(99,102,241,0.1);}
.search-btn{padding:1rem 2rem;background:var(--primary);color:white;border:none;border-radius:12px;cursor:pointer;font-weight:600;transition:all 0.3s;}
.search-btn:hover{background:var(--primary-dark);}
.filter-section{display:flex;gap:0.8rem;margin:2rem 0;flex-wrap:wrap;justify-content:center;}
.filter-btn{padding:0.6rem 1.5rem;background:var(--surface);color:var(--text-secondary);border:2px solid var(--border);border-radius:25px;cursor:pointer;font-weight:500;transition:all 0.3s;font-size:0.9rem;}
.filter-btn:hover{border-color:var(--primary);color:var(--primary);}
.filter-btn.active{background:var(--primary);color:white;border-color:var(--primary);}
.snippets-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(350px,1fr));gap:2rem;margin:3rem 0;}
.snippet-card{background:var(--surface);border:2px solid var(--border);border-radius:16px;padding:1.5rem;transition:all 0.3s;}
.snippet-card:hover{transform:translateY(-5px);box-shadow:0 15px 35px rgba(0,0,0,0.3);border-color:var(--primary);}
.snippet-header{display:flex;justify-content:space-between;align-items:start;margin-bottom:1rem;}
.snippet-title{font-size:1.3rem;flex:1;color:var(--text);}
.language-badge{padding:0.3rem 0.8rem;border-radius:20px;font-size:0.75rem;font-weight:700;text-transform:uppercase;}
.snippet-meta{display:flex;gap:1rem;margin-bottom:1rem;color:var(--text-secondary);font-size:0.9rem;}
.snippet-card pre{background:var(--background);border-radius:8px;padding:1rem;overflow-x:auto;margin:1rem 0;max-height:300px;}
.snippet-card code{font-family:'Courier New',monospace;font-size:0.9rem;}
.snippet-footer{display:flex;gap:1rem;margin-top:1rem;}
.like-btn,.copy-btn{flex:1;padding:0.7rem;border:2px solid var(--border);background:var(--card);color:var(--text);border-radius:8px;cursor:pointer;font-weight:600;transition:all 0.3s;}
.like-btn:hover{border-color:var(--danger);background:rgba(239,68,68,0.1);}
.like-btn.liked{background:var(--danger);border-color:var(--danger);color:white;}
.copy-btn:hover{border-color:var(--success);background:rgba(16,185,129,0.1);}
.loading{text-align:center;padding:3rem;color:var(--text-secondary);font-size:1.2rem;}
#toast-container{position:fixed;bottom:2rem;right:2rem;color:white;padding:1rem 1.5rem;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,0.3);z-index:1000;max-width:300px;display:none;opacity:0;}
@keyframes slideIn{from{transform:translateX(400px);opacity:0;}to{transform:translateX(0);opacity:1;}}
@keyframes slideOut{from{transform:translateX(0);opacity:1;}to{transform:translateX(400px);opacity:0;}}
.footer{background:var(--surface);border-top:2px solid var(--border);padding:2rem 0;margin-top:5rem;text-align:center;color:var(--text-secondary);}
@media(max-width:768px){.hero-title{font-size:2rem;}.snippets-grid{grid-template-columns:1fr;}.nav-wrapper{flex-direction:column;gap:1rem;}.nav-right{margin-left:0;}.search-box{flex-direction:column;}}
</style>
</head>
<body>
<header class="header">
<div class="container">
    <div class="nav-wrapper">

        <div class="logo">
            <span class="logo-icon">{ }</span>
            <span class="logo-text">KREATIXCODEHUB</span>
        </div>

        <nav class="nav">
            <div class="nav-left">

    <!-- 🔥 İLANLAR BUTONU (Nav-link gibi) -->
    <a href="kreatixcode/ilanlar.php" class="nav-link <?= basename($_SERVER['PHP_SELF'])=='ilanlar.php' ? 'active' : '' ?>">İlanlar</a>

    <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='index.php' ? 'active' : '' ?>" href="index.php">Ana Sayfa</a>
    <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='discover.php' ? 'active' : '' ?>" href="discover.php">Keşfet</a>

    <!-- Yeni Kod + Giriş Kontrolü -->
    <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='addcode.php' ? 'active' : '' ?>" href="<?php echo isset($_SESSION['user']) ? 'addcode.php' : 'login.php'; ?>">+ Yeni Kod</a>

</div>


            <div class="nav-right">
                <?php if(isset($_SESSION['user'])): ?>
                    <span class="user-name">👤 <?php echo htmlspecialchars($_SESSION['user']['username']); ?></span>
                    <a href="logout.php" class="btn-outline">Çıkış Yap</a>
                <?php else: ?>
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
<div class="hero">
<h1 class="hero-title">Kodlarını Paylaş, İlham Al</h1>
<p class="hero-subtitle">Geliştiriciler için modern kod snippet platformu</p>
<div class="search-box">
<input type="text" id="searchInput" placeholder="Kod ara... (başlık, dil, kod)" class="search-input">
<button class="search-btn" id="searchBtn">🔍 Ara</button>
</div>
</div>

<div class="filter-section">
<button class="filter-btn active" data-language="all">Tümü</button>
<button class="filter-btn" data-language="javascript">JavaScript</button>
<button class="filter-btn" data-language="python">Python</button>
<button class="filter-btn" data-language="java">Java</button>
<button class="filter-btn" data-language="php">PHP</button>
<button class="filter-btn" data-language="csharp">C#</button>
<button class="filter-btn" data-language="cpp">C++</button>
<button class="filter-btn" data-language="typescript">TypeScript</button>
<button class="filter-btn" data-language="go">Go</button>
<button class="filter-btn" data-language="rust">Rust</button>
<button class="filter-btn" data-language="ruby">Ruby</button>
<button class="filter-btn" data-language="swift">Swift</button>
<button class="filter-btn" data-language="kotlin">Kotlin</button>
<button class="filter-btn" data-language="css">CSS</button>
<button class="filter-btn" data-language="html">HTML</button>
<button class="filter-btn" data-language="sql">SQL</button>
</div>

<div id="snippets-container" class="snippets-grid">
<div class="loading">Yükleniyor...</div>
</div>
</div>
</main>

<footer class="footer">
<div class="container">
<p>&copy; 2025 KREATIXCODEHUB. Tüm hakları saklıdır.</p>

</div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js"></script>
<script>
if(!document.getElementById('toast-container')){
    const toastDiv=document.createElement('div');
    toastDiv.id='toast-container';
    document.body.appendChild(toastDiv);
}

const csrfToken = '<?php echo $_SESSION['csrftoken']; ?>';
const isUserLoggedIn = <?php echo isset($_SESSION['user'])?'true':'false'; ?>;
let allSnippets = [];
const container = document.getElementById('snippets-container');
const searchInput = document.getElementById('searchInput');
const searchBtn = document.getElementById('searchBtn');

document.addEventListener('DOMContentLoaded', loadSnippets);
searchBtn.addEventListener('click', searchSnippets);
searchInput.addEventListener('keypress',(e)=>{if(e.key==='Enter')searchSnippets();});
document.querySelectorAll('.filter-btn').forEach(btn=>{btn.addEventListener('click',(e)=>filterByLanguage(e.target.dataset.language,e));});

async function loadSnippets(){
    try{
        const res = await fetch('data/snippets.json');
        if(!res.ok) throw new Error('Snippets yüklenemedi');
        allSnippets = await res.json();
        displaySnippets(allSnippets);
    }catch(err){
        console.error(err);
        container.innerHTML='<div class="loading">📭 Kodlar yüklenemedi</div>';
        showToast('Kodlar yüklenemedi!','danger');
    }
}

function displaySnippets(snippets){
    if(!snippets || snippets.length===0){
        container.innerHTML='<div class="loading">📭 Henüz kod paylaşılmamış</div>';
        return;
    }
    container.innerHTML='';
    snippets.forEach(snippet=>{
        const card=document.createElement('div');
        card.className='snippet-card';
        card.dataset.id=snippet.id;
        const liked=JSON.parse(localStorage.getItem('likedSnippets')||'[]').includes(snippet.id)?'liked':'';
        card.innerHTML=`
            <div class="snippet-header">
                <h3 class="snippet-title">${escapeHtml(snippet.title)}</h3>
                <span class="language-badge language-${snippet.language}">${snippet.language.toUpperCase()}</span>
            </div>
            <div class="snippet-meta">
                <span>👤 ${escapeHtml(snippet.author)}</span>
                <span>📅 ${snippet.date}</span>
                ${snippet.views?`<span>👁 ${snippet.views}</span>`:''}
            </div>
            <pre><code class="language-${snippet.language}">${escapeHtml(snippet.code)}</code></pre>
            <div class="snippet-footer">
                <button class="like-btn ${liked}" data-id="${snippet.id}">❤ <span class="like-count">${snippet.likes}</span></button>
                <button class="copy-btn" data-id="${snippet.id}">📋 Kopyala</button>
            </div>`;
        container.appendChild(card);
        card.querySelector('.like-btn').addEventListener('click',e=>likeSnippet(e,snippet.id));
        card.querySelector('.copy-btn').addEventListener('click',e=>copyCode(e,snippet.id));
    });
    setTimeout(()=>hljs.highlightAll(),100);
}

function escapeHtml(text){const div=document.createElement('div');div.textContent=text;return div.innerHTML;}

function filterByLanguage(lang,event){
    document.querySelectorAll('.filter-btn').forEach(b=>b.classList.remove('active'));
    event.target.classList.add('active');
    displaySnippets(lang==='all'?allSnippets:allSnippets.filter(s=>s.language===lang));
}

function searchSnippets(){
    const q=searchInput.value.toLowerCase().trim();
    if(!q){displaySnippets(allSnippets);showToast('Tüm kodlar gösteriliyor','info');return;}
    const f=allSnippets.filter(s=>s.title.toLowerCase().includes(q)||s.code.toLowerCase().includes(q)||s.language.toLowerCase().includes(q)||s.author.toLowerCase().includes(q));
    displaySnippets(f);
    showToast(f.length?`${f.length} sonuç bulundu`:'Sonuç bulunamadı',f.length?'success':'warning');
}

async function likeSnippet(event, snippetId){
    event.stopPropagation();
    if(!isUserLoggedIn){showToast('Beğenmek için giriş yapmalısınız!','warning');return;}
    const card=document.querySelector(`.snippet-card[data-id="${snippetId}"]`);
    const likeBtn=card.querySelector('.like-btn');
    const lc=card.querySelector('.like-count');
    let likedSnippets = JSON.parse(localStorage.getItem('likedSnippets')||'[]');
    if(likedSnippets.includes(snippetId)){showToast('Bu kodu zaten beğendiniz!','info');return;}
    try{
        const response = await fetch('like.php',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-Token':csrfToken},body:JSON.stringify({id:snippetId})});
        if(!response.ok) throw new Error(`HTTP Hata! Durum: ${response.status}`);
        const data = await response.json();
        if(data.success){
            likedSnippets.push(snippetId);
            localStorage.setItem('likedSnippets',JSON.stringify(likedSnippets));
            likeBtn.classList.add('liked');
            lc.textContent = data.likes;
            showToast('Beğenildi! ❤','success');
        }else showToast(data.message||'Beğenme işlemi başarısız oldu!','danger');
    }catch(err){console.error(err);showToast('Beğenme hatası: '+err.message,'danger');}
}

function copyCode(event, snippetId){
    event.stopPropagation();
    const card=document.querySelector(`.snippet-card[data-id="${snippetId}"]`);
    const code=card.querySelector('pre code').textContent;
    navigator.clipboard.writeText(code).then(()=>showToast('Kod panoya kopyalandı! 📋','success')).catch(err=>{console.error(err);showToast('Kopyalama başarısız oldu.','danger');});
}

function showToast(msg, type = 'info') {
    const t = document.getElementById('toast-container');
    if (!t) return;

    let color;
    switch (type) {
        case 'success': color='var(--success)'; break;
        case 'danger': case 'error': color='var(--danger)'; break;
        case 'warning': color='var(--warning)'; break;
        default: color='var(--primary)'; break;
    }
    t.style.background=color;
    t.innerHTML=msg;
    t.style.display='block';
    t.style.animation='slideIn 0.5s forwards';
    setTimeout(()=>{
        t.style.animation='slideOut 0.5s forwards';
        setTimeout(()=>{t.style.display='none';},500);
    },2500);
}
</script>
</body>
</html>
