<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yeni Kod Ekle - KreatixCode</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/atom-one-dark.min.css">
    <style>
        body {
            background: #0f172a;
            color: #f1f5f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            max-width: 700px;
            margin: 5rem auto;
            background: #1e293b;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }
  h2 {
    text-align: center;
    margin-bottom: 1.5rem;
    color: #8b5cf6; /* Mor ton */
}



        form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        input, select, textarea {
            padding: 0.8rem 1rem;
            border-radius: 10px;
            border: 2px solid #475569;
            background: #0f172a;
            color: #f1f5f9;
            font-size: 1rem;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.2);
        }
        button {
            padding: 0.8rem;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg,#6366f1,#8b5cf6);
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(99,102,241,0.3);
        }
        .msg {
            text-align: center;
            font-weight: 600;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Yeni Kod Ekle</h2>
        <div class="msg" id="msg"></div>
        <form id="addSnippetForm">
            <input type="text" name="title" placeholder="Başlık" required>
            <select name="language" required>
                <option value="">Dil Seçin</option>
                <option value="javascript">JavaScript</option>
                <option value="python">Python</option>
                <option value="java">Java</option>
                <option value="php">PHP</option>
                <option value="csharp">C#</option>
                <option value="cpp">C++</option>
                <option value="typescript">TypeScript</option>
                <option value="go">Go</option>
                <option value="rust">Rust</option>
                <option value="ruby">Ruby</option>
                <option value="swift">Swift</option>
                <option value="kotlin">Kotlin</option>
                <option value="css">CSS</option>
                <option value="html">HTML</option>
                <option value="sql">SQL</option>
            </select>
            <textarea name="code" placeholder="Kodunuz..." rows="10" required></textarea>
            <button type="submit">Ekle</button>
        </form>
    </div>

    <script>
        const form = document.getElementById('addSnippetForm');
        const msg = document.getElementById('msg');

        form.addEventListener('submit', e=>{
            e.preventDefault();
            msg.innerText = '';
            const formData = new FormData(form);
            formData.append('author', '<?php echo $_SESSION['user']['username']; ?>');

            fetch('add_code_submit.php', {
                method: 'POST',
                body: formData
            })
            .then(res=>res.json())
            .then(data=>{
                if(data.status === 'success'){
                    msg.style.color = '#10b981';
                    msg.innerText = 'Snippet eklendi! Ana sayfada görebilirsiniz.';
                    form.reset();
                } else {
                    msg.style.color = '#ef4444';
                    msg.innerText = data.msg;
                }
            })
            .catch(err=>{
                msg.style.color = '#ef4444';
                msg.innerText = 'Bir hata oluştu.';
                console.error(err);
            });
        });
    </script>
</body>
</html>
