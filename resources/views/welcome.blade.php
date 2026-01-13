{{-- resources/views/home.blade.php --}}
@if(!session('is_login'))

{{-- ================= LOGIN PAGE ================= --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="login-page">

    <div class="login-box">
        <div class="login-logo">
            <span>HA</span>
        </div>

        <h2>MASUK BRAY</h2>

        @if(session('error'))
            <p style="color:red">{{ session('error') }}</p>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="btn-login">LOGIN</button>
        </form>
    </div>

</body>
</html>

@else

{{-- ================= PORTFOLIO PAGE ================= --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PORTOFOLIO</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

{{-- ================= HEADER ================= --}}
<header>
    <div class="navbar">
        <div class="container">
            <div class="navbar-box">
                <ul class="menu">
                    <li><a href="#tentang">Tentang</a></li>
                    <li><a href="#skill">Skill</a></li>
                    <li><a href="#tools">Tools</a></li>
                    <li><a href="#contact">Kontak</a></li>
                    <li><a href="#proyek">Proyek</a></li>
                    <li><a href="/logout" style="color:red">Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</header>

{{-- ================= HERO ================= --}}
<div class="hero">
    <div class="container">
        <div class="hero-box">
            <img src="{{ asset('images/hero.jpeg') }}" alt="foto profil">
            <h1>Hai, Saya <span id="element"></span></h1>
        </div>
    </div>
</div>

{{-- ================= SECTION LOGO ================= --}}
<div class="section-logo">
    <span>HA</span>
</div>

{{-- ================= TENTANG ================= --}}
<div class="tentang">
    <div class="container">
        <h2 id="tentang">Tentang</h2>

        <div class="tentang-box">
            <div class="box">
                <img src="{{ asset('images/hero.jpeg') }}" alt="foto profil">

                <div>
                    <p>
                        Hai, Nama aku <span>M.ABDUL HAQSYIST AL ANWAR</span>, aku lulusan SMA Al Khairiyah
                        dan sekarang lagi mulai perjalanan baru sebagai mahasiswa IT.
                        Walaupun dari SMA dan nyebrang ke dunia IT, aku nganggep ini bukan halangan
                        tapi tantangan.
                    </p>

                    <ul class="menu">
                        <li><a href="#tentang">Tentang</a></li>
                        <li><a href="#tools">Tools</a></li>
                        <li><a href="#proyek">Skill</a></li>
                    </ul>

                    <br>
                    <a href="#proyek">lihat Daftar proyek</a>
                </div>
            </div>

            <div class="box"></div>
        </div>
    </div>
</div>

{{-- ================= SKILL ================= --}}
<div class="skill">
    <div class="container">
        <h2 id="skill">Skill</h2>

        <div class="skill-box">
            <div class="skill-card">
                <img src="{{ asset('images/html.png') }}">
                <h3>HTML</h3>
                <span>Basic</span>
            </div>

            <div class="skill-card">
                <img src="{{ asset('images/css.png') }}">
                <h3>CSS</h3>
                <span>Basic</span>
            </div>

            <div class="skill-card">
                <img src="{{ asset('images/javascript.png') }}">
                <h3>JavaScript</h3>
                <span>Basic</span>
            </div>
        </div>
    </div>
</div>

{{-- ================= TOOLS ================= --}}
<div class="box">
    <h1 id="tools">Tool yang digunakan</h1>
    <p>Berikut ini tool yang sering dipakai:</p>

    <div class="tools">
        <div class="tools-box">
            <img src="{{ asset('images/vscode.png') }}">
            <div class="tools-desc">
                <h3>Visual Studio Code</h3>
                <p>Code Editor</p>
            </div>
        </div>

    <div class="tools-box show">
            <img src="{{ asset('images/html.png') }}">
            <div class="tools-desc">
                <h3>HTML</h3>
                <p>Markup Language</p>
            </div>
        </div>
    </div>
</div>

        <div class="tools-box">
            <img src="{{ asset('images/css.png') }}">
            <div class="tools-desc">
                <h3>CSS</h3>
                <p>Cascading Style Sheets</p>
            </div>
        </div>

        <div class="tools-box show">
            <img src="{{ asset('images/javascript.png') }}">
            <div class="tools-desc">
                <h3>JavaScript</h3>
                <p>Language</p>
            </div>
        </div>
    </div>
</div>

{{-- ================= PROYEK ================= --}}
<div class="proyek">
    <div class="container">
        <h2 id="proyek">Proyek</h2>
        <p class="proyek-desc"><span>Beberapa project yang pernah saya buat</span></p>

        <div class="proyek-box">

            <div class="proyek-card">
                <a href="{{ asset('images/proyek1 (1).png') }}" target="_blank">
                    <img src="{{ asset('images/proyek1 (1).png') }}" alt="Project 1">
                </a>
                <h3>Web Portfolio</h3>
                <p>Proyek sederhana</p>
                <a href="{{ asset('images/proyek1 (1).png') }}" target="_blank">
                    Lihat Project/Proyek
                </a>
            </div>

            <div class="proyek-card">
                <a href="{{ asset('images/proyek2.png') }}" target="_blank">
                    <img src="{{ asset('images/proyek2.png') }}" alt="Project 2">
                </a>
                <h3>Login System</h3>
                <p>Proyek sederhana</p>
                <a href="{{ asset('images/proyek2.png') }}" target="_blank">
                    Lihat Project/Proyek
                </a>
            </div>

            <div class="proyek-card">
                <a href="{{ asset('images/proyek5.png') }}" target="_blank">
                    <img src="{{ asset('images/proyek5.png') }}" alt="Project 3">
                </a>
                <h3>Landing Page</h3>
                <p>Proyek latihan menggunakan HTML dan CSS</p>
                <a href="{{ asset('images/proyek5.png') }}" target="_blank">
                    Lihat Project/Proyek
                </a>
            </div>

            <div class="proyek-card">
                <a href="{{ asset('images/proyek4.png') }}" target="_blank">
                    <img src="{{ asset('images/proyek4.png') }}" alt="Project 4">
                </a>
                <h3>Contact Page</h3>
                <p>Jasa joki game ML: solusi naik rank dengan cepat</p>
                <a href="{{ asset('images/proyek4.png') }}" target="_blank">
                    Lihat Project/Proyek
                </a>
            </div>

        </div>
    </div>
</div>

{{-- ================= CONTACT ================= --}}
<div class="contact">
    <div class="container">
        <h2 id="contact">Kontak</h2>

        <div class="contact-list">
            <div class="item">
                <img src="{{ asset('images/wa.png') }}">
                <a href="https://web.whatsapp.com/089637880467" target="_blank">
                    0896-3788-0467
                </a>
            </div>

            <div class="item">
                <img src="{{ asset('images/ig.png') }}">
                <a href="https://www.instagram.com/aqsyist" target="_blank">
                    @M.A.haqsyist
                </a>
            </div>

            <div class="item">
                <img src="{{ asset('images/github.png') }}">
                <a href="https://github.com/haqsyistalanwar" target="_blank">
                    github.com/haqsyistalanwar
                </a>
            </div>

            <div class="item">
                <img src="{{ asset('images/google.jpg') }}">
                <a href="mailto:hhaqsyis@gmail.com">
                    hhaqsyis@gmail.com
                </a>
            </div>
        </div>
    </div>
</div>

{{-- ================= SCRIPT ================= --}}
<script src="{{ asset('js/script.js') }}"></script>
<script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>
<script>
    new Typed('#element', {
        strings: ["M.A.Haqsyist", "A.A"],
        typeSpeed: 100,
        loop: true,
        showCursor: false,
    });
</script>

</body>
</html>
@endif
