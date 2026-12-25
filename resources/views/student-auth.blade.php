<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Đăng nhập · Chạm</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap');
        *{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:28px;background:radial-gradient(ellipse at 10% 10%,#dcecff 0,transparent 40%),radial-gradient(ellipse at 90% 90%,#e9ddff 0,transparent 42%),linear-gradient(135deg,#edf4ff,#e9f1ff 55%,#f1eaff);color:#102879;font-family:'DM Sans',sans-serif}button,input{font:inherit}.auth-shell{width:min(100%,1050px);min-height:590px;display:grid;grid-template-columns:1.05fr .95fr;overflow:hidden;border:1px solid #cfdefb;border-radius:30px;background:linear-gradient(120deg,rgba(221,238,255,.88),rgba(239,231,255,.88));box-shadow:0 24px 70px #344f8e20}.intro{position:relative;display:flex;flex-direction:column;justify-content:center;padding:44px 48px;overflow:hidden}.intro:after{content:'✦';position:absolute;right:35px;bottom:15px;font-size:170px;line-height:1;color:#8b76f51a}.logo{width:min(100%,270px);height:auto;object-fit:contain;margin:0 0 44px}.intro h1{position:relative;z-index:1;margin:0 0 14px;font:800 clamp(30px,4vw,44px)/1.12 Manrope,sans-serif;letter-spacing:-1.3px;color:#102b9b}.intro p{position:relative;z-index:1;max-width:410px;margin:0;color:#314c9b;font-size:16px;line-height:1.65}.spark{position:relative;z-index:1;margin-top:32px;display:flex;gap:10px;flex-wrap:wrap}.spark span{padding:8px 12px;border:1px solid #ccdcfb;border-radius:20px;background:#e5efff;color:#24449b;font-size:12px}.form-side{display:flex;align-items:center;padding:46px;background:rgba(233,241,255,.72);border-left:1px solid #d2def6}.form-wrap{width:100%;max-width:390px;margin:auto}.eyebrow{color:#6c66c9;font-weight:800;font-size:11px;letter-spacing:1.1px}.form-wrap h2{margin:9px 0 7px;font:800 30px Manrope,sans-serif;color:#102b9b}.hint{margin:0 0 25px;color:#6478ae;font-size:14px;line-height:1.5}.field-wrap{margin:0 0 15px}.field-wrap label{display:block;margin-bottom:7px;font-size:13px;font-weight:700;color:#203985}.field-wrap input{width:100%;height:48px;padding:0 14px;border:1px solid #cbdaf7;border-radius:12px;outline:none;background:rgba(228,239,255,.9);color:#102879}.field-wrap input:focus{border-color:#6d9bf6;box-shadow:0 0 0 3px #679af51c}.primary{width:100%;min-height:48px;margin-top:5px;border:0;border-radius:13px;background:linear-gradient(100deg,#087cf1,#318ff2);color:#fff;font-weight:800;cursor:pointer;box-shadow:0 8px 18px #1877db2e}.primary:disabled{opacity:.65;cursor:wait}.switch{width:100%;margin-top:18px;border:0;background:transparent;color:#314ba2;font-weight:700;cursor:pointer}.error{min-height:20px;margin:8px 0 0;color:#b4233a;font-size:13px;white-space:pre-line}.back{display:inline-block;margin-top:18px;color:#4f65a7;font-size:12px;text-decoration:none}.back:hover{text-decoration:underline}.hidden{display:none!important}
        @media(max-width:760px){body{padding:14px}.auth-shell{grid-template-columns:1fr;min-height:0;border-radius:24px}.intro{padding:24px 25px 18px}.logo{width:190px;margin-bottom:22px}.intro h1{font-size:30px}.intro p{font-size:14px}.spark{margin-top:18px}.form-side{padding:26px 25px 32px;border-left:0;border-top:1px solid #d2def6}.form-wrap h2{font-size:26px}.hint{margin-bottom:19px}}
        .auth-language{position:fixed;top:16px;right:20px;z-index:5;padding:9px 12px;border:1px solid #d3def7;border-radius:12px;background:#ffffffd9;color:#173a9d;font-weight:600}
    @media(max-width:760px){
 body{display:block;min-height:100dvh;padding:12px}
 .auth-language{position:absolute;top:24px;right:24px;font-size:13px;min-height:40px}
 .auth-shell{width:100%;margin:auto}
 .intro{padding:15px 18px 18px}
 .intro .logo{width:42%;max-width:165px;margin:0 0 14px}
 .intro h1{font-size:24px;line-height:1.2;margin:0}
 .intro p,.intro .spark{display:none}
 .form-side{padding:22px 18px}
 .form-wrap{min-width:0;width:100%}
 .form-wrap input{font-size:16px;min-height:46px}
 .form-wrap button{min-height:44px}
}</style>
</head>
<body>
<select id="authLanguage" class="auth-language" aria-label="Language"><option value="vi">Tiếng Việt</option><option value="en">English</option></select>
<main class="auth-shell">
    <section class="intro" aria-label="Chạm">
        <img class="logo" src="{{ asset('logo-cham-transparent.png') }}" alt="Chạm — Khám phá năng lực, định hướng tương lai">
        <h1>Hiểu rõ bản thân.<br>Vững bước tương lai.</h1>
        <p>Đăng nhập để khám phá năng lực, xem kết quả đánh giá và tiếp tục lộ trình phát triển của bạn.</p>
        <div class="spark"><span>✦ Khám phá thế mạnh</span><span>⌁ Định hướng nghề nghiệp</span></div>
    </section>
    <section class="form-side">
        <div class="form-wrap">
            <span class="eyebrow" id="eyebrow">CHẠM · KHÔNG GIAN CÁ NHÂN</span>
            <h2 id="formTitle">Chào mừng bạn</h2>
            <p class="hint" id="formHint">Đăng nhập để vào giao diện sinh viên.</p>
            <form id="authForm" novalidate>
                <div class="field-wrap hidden" id="nameWrap"><label for="name">Họ và tên</label><input id="name" name="name" autocomplete="name" maxlength="120"></div>
                <div class="field-wrap"><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="username" required></div>
                <div class="field-wrap"><label for="password">Mật khẩu</label><input id="password" name="password" type="password" autocomplete="current-password" required></div>
                <div class="field-wrap hidden" id="confirmWrap"><label for="password_confirmation">Nhập lại mật khẩu</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"></div>
                <p class="error" id="error" role="alert"></p>
                <button class="primary" id="submit" type="submit">Đăng nhập</button>
            </form>
            <button class="switch" id="switchMode" type="button">Chưa có tài khoản? Đăng ký</button>
        </div>
    </section>
</main>
<script>
(()=>{
 const form=document.getElementById('authForm'),error=document.getElementById('error'),submit=document.getElementById('submit');
 const nameWrap=document.getElementById('nameWrap'),confirmWrap=document.getElementById('confirmWrap');let registering=false;
 const setMode=()=>{nameWrap.classList.toggle('hidden',!registering);confirmWrap.classList.toggle('hidden',!registering);document.getElementById('formTitle').textContent=registering?'Tạo tài khoản':'Chào mừng bạn';document.getElementById('formHint').textContent=registering?'Tạo tài khoản để lưu kết quả và tiến độ khảo sát.':'Đăng nhập để vào giao diện sinh viên.';submit.textContent=registering?'Tạo tài khoản':'Đăng nhập';document.getElementById('switchMode').textContent=registering?'Đã có tài khoản? Đăng nhập':'Chưa có tài khoản? Đăng ký';document.getElementById('password').autocomplete=registering?'new-password':'current-password';error.textContent=''};
 document.getElementById('switchMode').addEventListener('click',()=>{registering=!registering;setMode()});
 form.addEventListener('submit',async event=>{event.preventDefault();error.textContent='';const data=Object.fromEntries(new FormData(form));if(registering&&data.password!==data.password_confirmation){error.textContent='Mật khẩu nhập lại chưa khớp.';return}submit.disabled=true;submit.textContent=registering?'Đang tạo tài khoản…':'Đang đăng nhập…';try{const response=await fetch(registering?'{{ route('student.register') }}':'{{ route('student.login') }}',{method:'POST',credentials:'same-origin',headers:{'Accept':'application/json','Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'X-Requested-With':'XMLHttpRequest'},body:JSON.stringify(data)});const result=await response.json().catch(()=>({message:'Không thể kết nối máy chủ.'}));if(!response.ok){error.textContent=result.errors?Object.values(result.errors).flat().join('\n'):(result.message||'Thông tin đăng nhập chưa chính xác.');return}window.location.replace('/') }catch(e){error.textContent='Không thể kết nối máy chủ. Vui lòng thử lại.'}finally{submit.disabled=false;submit.textContent=registering?'Tạo tài khoản':'Đăng nhập'}});
})();
</script>
<script src="{{ asset('js/cham-i18n.js') }}"></script>
</body>
</html>
