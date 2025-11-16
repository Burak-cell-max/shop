<?php
session_start();

// Zaten giriş yapmışsa ana sayfaya yönlendir
if(isset($_SESSION['user'])){
    header('Location: index.php');
    exit;
}

// CSRF token oluştur
if(!isset($_SESSION['csrf_token'])){
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $csrf = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';

    if(!$username || !$email || !$password){
        $error = 'Tüm alanları doldurmalısınız!';
    } elseif($csrf !== $_SESSION['csrf_token']){
        $error = 'Geçersiz form gönderimi!';
    } else {
        $usersFile = 'users.json';
        $users = file_exists($usersFile) ? json_decode(file_get_contents($usersFile), true) : [];

        // Kullanıcı adı veya email kontrolü
        foreach($users as $user){
            if($user['username'] === $username){
                $error = 'Bu kullanıcı adı zaten kullanılıyor!';
                break;
            }
            if($user['email'] === $email){
                $error = 'Bu email zaten kayıtlı!';
                break;
            }
        }

        if(!$error){
            $newUser = [
                'id' => count($users) + 1,
                'username' => $username,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ];
            $users[] = $newUser;
            file_put_contents($usersFile, json_encode($users, JSON_PRETTY_PRINT));

            // Başarılı kayıt → login.php’ye yönlendir
            header('Location: login.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Üye Ol - KreatixCode</title>
<style>
* {margin:0; padding:0; box-sizing:border-box;}
:root {
--primary:#6366f1; --secondary:#8b5cf6; --background:#0f172a;
--surface:#1e293b; --card:#334155; --text:#f1f5f9;
--text-secondary:#cbd5e1; --border:#475569; --danger:#ef4444;
}
body {font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif; background:var(--background); color:var(--text); min-height:100vh; display:flex; align-items:center; justify-content:center;}
.container {max-width:450px; width:90%; margin:2rem auto;}
.auth-card {background:var(--surface); border:2px solid var(--border); border-radius:16px; padding:3rem; box-shadow:0 20px 50px rgba(0,0,0,0.3);}
.logo {text-align:center; margin-bottom:2rem;}
.logo-icon {font-size:3rem; color:var(--primary);}
.logo-text {font-size:2rem; font-weight:bold; background:linear-gradient(135deg,var(--primary),var(--secondary)); -webkit-background-clip:text; background-clip:text; -webkit-text-fill-color:transparent; display:block; margin-top:0.5rem;}
h1 {text-align:center; margin-bottom:2rem; font-size:1.8rem;}
.form-group {margin-bottom:1.5rem;}
label {display:block; margin-bottom:0.5rem; color:var(--text-secondary); font-weight:500;}
input {width:100%; padding:1rem; background:var(--background); border:2px solid var(--border); border-radius:8px; color:var(--text); font-size:1rem; transition:all 0.3s;}
input:focus {outline:none; border-color:var(--primary); box-shadow:0 0 0 3px rgba(99,102,241,0.1);}
.btn {width:100%; padding:1rem; background:linear-gradient(135deg,var(--primary),var(--secondary)); color:white; border:none; border-radius:8px; font-size:1rem; font-weight:600; cursor:pointer; transition:all 0.3s;}
.btn:hover {transform:translateY(-2px); box-shadow:0 10px 25px rgba(99,102,241,0.3);}
.error {background:rgba(239,68,68,0.1); border:2px solid var(--danger); color:var(--danger); padding:1rem; border-radius:8px; margin-bottom:1.5rem;}
.links {text-align:center; margin-top:1.5rem;}
.links a {color:var(--primary); text-decoration:none; font-weight:500;}
.links a:hover {text-decoration:underline;}
</style>
</head>
<body>
<div class="container">
<div class="auth-card">
<div class="logo">
<div class="logo-icon">{ }</div>
<span class="logo-text">KreatixCode</span>
</div>
<h1>Üye Ol</h1>

<?php if($error): ?>
<div class="error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST">
<input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
<div class="form-group">
<label for="username">Kullanıcı Adı</label>
<input type="text" id="username" name="username" required>
</div>
<div class="form-group">
<label for="email">Email</label>
<input type="email" id="email" name="email" required>
</div>
<div class="form-group">
<label for="password">Şifre</label>
<input type="password" id="password" name="password" required>
</div>
<button type="submit" class="btn">Üye Ol</button>
</form>

<div class="links">
Zaten hesabınız var mı? <a href="login.php">Giriş Yap</a><br>
<a href="index.php" style="margin-top:1rem; display:inline-block;">← Ana Sayfaya Dön</a>
</div>
</div>
</div>
</body>
</html>
