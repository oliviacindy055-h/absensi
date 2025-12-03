<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
</head>
<!-- <body class="bg-dark text-white" -->
    

    <style>
    body {
        margin: 0;
        padding: 0;
        height: 100vh;
        background: linear-gradient(135deg,
            red,
            orange,
            yellow,
            green,
            cyan,
            blue,
            purple
        );
        background-size: 400% 400%;
        animation: rainbow 12s ease infinite;
        color: white;
    }

    @keyframes rainbow {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
</style>

    <div class="container-fluid" style="padding-top: 10%; text-align: center">
        <h1 class="judul-animasi" style="font-size:48px; font-weight:700; line-height:1.3;">
            Selamat Datang <br>
            Di Sistem Absensi Karyawan <br>
            PT. Sinar Perkasa Abadi <br>
        </h1>

    </div>

<div class="text-center">
    <button id="btnKabur" class="btn btn-primary btn-lg"
        style="padding:15px 30px; font-size:24px; border-radius:12px; margin-top:2em; position: relative;">
        <a href="admin" class="text-white text-decoration-none">LOGIN NGGA KENA</a>
    </button>
</div>

<!-- <script>
    let kaburCount = 0;

    const btn = document.getElementById('btnKabur');

    btn.addEventListener('mouseenter', () => {
        if (kaburCount < 10) {
            const maxX = window.innerWidth - btn.offsetWidth;
            const maxY = window.innerHeight - btn.offsetHeight;

            const randomX = Math.random() * maxX;
            const randomY = Math.random() * maxY;

            btn.style.position = "absolute";
            btn.style.left = randomX + "px";
            btn.style.top = randomY + "px";

            kaburCount++;
        }
    });
</script> -->


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>
</html>