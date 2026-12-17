@extends('layouts.auth')

@section('content')
<div class="auth-page d-flex align-items-center justify-content-center" style="min-height:80vh;">
    <div class="auth-bg">
        <span class="bubble b1"></span>
        <span class="bubble b2"></span>
        <span class="bubble b3"></span>
    </div>

    <div class="login-card" id="loginCard" role="region" aria-label="Login form">
        <div class="card-body">
            <h2 class="title">Selamat Datang</h2>
            <p class="subtitle">Silakan masuk untuk melanjutkan</p>

            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ url('/login') }}" class="form-animated">
                @csrf

                <div class="form-group floating">
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autocomplete="username">
                    <label for="email">Email</label>
                </div>

                <div class="form-group floating">
                    <input type="password" name="password" id="password" class="form-control" required autocomplete="current-password">
                    <label for="password">Password</label>
                </div>

                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label small" for="remember">Remember me</label>
                    </div>
                    <a href="#" class="small text-muted">Lupa password?</a>
                </div>

                <div class="d-grid">
                    <button class="btn btn-primary btn-lg btn-animate" type="submit">Masuk</button>
                </div>

                <div class="text-center mt-3">
                    <a href="/" class="text-muted">Kembali ke Beranda</a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .auth-page{ position:relative; padding:40px 20px; }
    .auth-bg{ position:absolute; inset:0; overflow:hidden; z-index:0; }
    .bubble{ position:absolute; border-radius:50%; opacity:0.25; filter: blur(20px); animation: float 8s ease-in-out infinite; }
    .b1{ width:300px; height:300px; background:linear-gradient(135deg,#7dd3fc,#60a5fa); top:-60px; left:-80px; animation-duration:12s; }
    .b2{ width:220px; height:220px; background:linear-gradient(135deg,#c7b8ff,#fbcfe8); bottom:-60px; right:-100px; animation-duration:10s; }
    .b3{ width:160px; height:160px; background:linear-gradient(135deg,#bbf7d0,#86efac); top:30%; right:10%; animation-duration:14s; }
    @keyframes float{ 0%{transform:translateY(0) translateX(0)} 50%{transform:translateY(-20px) translateX(10px)} 100%{transform:translateY(0) translateX(0)} }

    .login-card{ position:relative; z-index:2; width:420px; max-width:92vw; border-radius:16px; box-shadow:0 10px 30px rgba(2,6,23,0.2); overflow:hidden; transform-style:preserve-3d; transition:transform .25s ease, box-shadow .25s ease; background: linear-gradient(180deg, rgba(255,255,255,0.9), rgba(245,247,250,0.9)); }
    .login-card .card-body{ padding:32px; }
    .login-card .title{ margin:0 0 4px 0; font-weight:700; }
    .login-card .subtitle{ margin:0 0 18px 0; color:#6b7280 }

    .form-group.floating{ position:relative; margin-bottom:18px; }
    .form-group.floating input{ height:48px; padding:14px 12px 6px 12px; border-radius:8px; border:1px solid #e6eef7; background:transparent; transition:box-shadow .18s, border-color .18s; }
    .form-group.floating label{ position:absolute; left:12px; top:12px; pointer-events:none; font-size:13px; color:#6b7280; transition: transform .18s ease, font-size .18s ease, top .18s ease; background:transparent; }
    .form-group.floating input:focus{ outline:none; box-shadow:0 6px 18px rgba(59,130,246,0.12); border-color:#60a5fa; }
    .form-group.floating input:focus + label,
    .form-group.floating input:not(:placeholder-shown) + label{ transform:translateY(-10px); font-size:12px; }

    .btn-animate{ transition:transform .18s ease, box-shadow .18s ease; }
    .btn-animate:active{ transform:translateY(1px) scale(.998); }

    /* subtle hover for card */
    .login-card:hover{ transform:translateY(-6px) rotateX(1deg); box-shadow:0 18px 40px rgba(2,6,23,0.25); }

    @media (max-width:576px){ .login-card{ width:100%; border-radius:12px } }
</style>

<script>
    (function(){
        const card = document.getElementById('loginCard');
        // card tilt effect based on mouse position
        function handleMove(e){
            const rect = card.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width - 0.5;
            const y = (e.clientY - rect.top) / rect.height - 0.5;
            const rotX = (y * 8) * -1;
            const rotY = x * 12;
            card.style.transform = `perspective(800px) rotateX(${rotX}deg) rotateY(${rotY}deg)`;
        }
        function handleLeave(){ card.style.transform = ''; }
        card.addEventListener('mousemove', handleMove);
        card.addEventListener('mouseleave', handleLeave);

        // simple entrance animation
        card.style.opacity = 0;
        card.style.transform = 'translateY(12px)';
        requestAnimationFrame(()=>{
            setTimeout(()=>{ card.style.transition = 'opacity .45s ease, transform .45s ease'; card.style.opacity = 1; card.style.transform = '' }, 80);
        });

        // floating label support for autofill/old value
        document.querySelectorAll('.form-group.floating input').forEach(inp=>{
            if(inp.value) inp.dispatchEvent(new Event('input'));
        });
    })();
</script>

@endsection
