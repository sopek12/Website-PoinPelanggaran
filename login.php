<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Pelanggaran Siswa - Login</title>
    <!-- Import Global Style -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-body">
    
    <div class="glass-card login-container">
        
        <div class="auth-header">
            <div class="auth-icon-shield">
                <!-- SVG Shield Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" fill="currentColor">
                  <path d="M208,40H48A16,16,0,0,0,32,56v58.77c0,89.61,75.82,119.34,91,124.39a15.53,15.53,0,0,0,9.9,0C148.18,234.11,224,204.38,224,114.77V56A16,16,0,0,0,208,40ZM128,222.86C116.59,218.83,48,193.38,48,114.77V56H128Z"></path>
                  <path d="M128,56H208v58.77c0,78.61-68.59,104.06-80,108.09Z"></path>
                </svg>
            </div>
            <h2 class="login-title">Selamat Datang</h2>
            <span class="login-subtitle">Sistem Informasi Pelanggaran Siswa</span>
        </div>
        
        <form action="process/login_process.php" method="post">
            <div class="form-group">
                <label for="username">Username atau NIS</label>
                <div class="input-icon-wrapper">
                    <!-- SVG User Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" fill="currentColor"><path d="M230.92,212c-15.23-26.33-38.7-45.21-66.09-54.16a72,72,0,1,0-73.66,0C63.78,166.78,40.31,185.66,25.08,212a8,8,0,1,0,13.85,8c18.84-32.56,52.14-52,89.07-52s70.23,19.44,89.07,52a8,8,0,1,0,13.85-8ZM72,96a56,56,0,1,1,56,56A56.06,56.06,0,0,1,72,96Z"></path></svg>
                    <input type="text" id="username" name="username" placeholder="Masukkan ID Anda" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-icon-wrapper">
                    <!-- SVG Lock Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" fill="currentColor"><path d="M208,80H176V56a48,48,0,0,0-96,0V80H48A16,16,0,0,0,32,96V208a16,16,0,0,0,16,16H208a16,16,0,0,0,16-16V96A16,16,0,0,0,208,80ZM96,56a32,32,0,0,1,64,0V80H96ZM208,208H48V96H208V208Zm-68-56a12,12,0,1,1-12-12A12,12,0,0,1,140,152Z"></path></svg>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>
            </div>
            
            <div class="checkbox-group">
                <input type="checkbox" id="show-password" onclick="togglePassword()">
                <label for="show-password">Tampilkan Password</label>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">
                Masuk ke Sistem
            </button>
        </form>

        <div class="demo-box">
            <div style="font-weight: 600; color: #000; margin-bottom: 5px;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" fill="currentColor" style="width: 16px; height: 16px; vertical-align: -3px; margin-right: 4px;"><path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm16-40a8,8,0,0,1-8,8,16,16,0,0,1-16-16V128a8,8,0,0,1,0-16,16,16,0,0,1,16,16v40A8,8,0,0,1,144,176ZM112,84a12,12,0,1,1,12,12A12,12,0,0,1,112,84Z"></path></svg> Info Demo:
            </div>
            Gunakan akun berikut untuk mencoba fitur:
            <div style="margin-top: 10px; line-height: 1.8;">
                Akun Guru: <strong style="color:#000">anjani</strong> | Pass: <strong style="color:#000">GuruBK</strong><br>
                Akun Siswa: <strong style="color:#000">8312</strong> | Pass: <strong style="color:#000">Siswa123</strong>
            </div>
        </div>

    </div>

    <!-- Toggle Password Script -->
    <script>
        function togglePassword() {
            var x = document.getElementById("password");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }
    </script>
</body>
</html>