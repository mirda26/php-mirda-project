<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Belajar API PHP</title>

<style>
body{
    margin:0;
    font-family:Arial,sans-serif;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#0f2027,#2c5364,#4facfe);
}

.box{
    width:340px;
    padding:24px;
    border-radius:14px;
    background:rgba(255,255,255,.85);
    backdrop-filter:blur(10px);
    box-shadow:0 15px 40px rgba(0,0,0,.3);
}

h1{
    text-align:center;
    color:#1e90ff;
    margin-bottom:16px;
}

label{
    font-size:14px;
    font-weight:bold;
}

input,textarea{
    width:100%;
    padding:10px;
    margin:6px 0 14px;
    border:1px solid #ccc;
    border-radius:7px;
    font-size:14px;
    box-sizing:border-box;
}

textarea{
    height:80px;
    resize:none;
}

input:focus,textarea:focus{
    outline:none;
    border-color:#1e90ff;
    box-shadow:0 0 6px rgba(30,144,255,.5);
}

button{
    width:100%;
    padding:11px;
    background:linear-gradient(135deg,#1e90ff,#4facfe);
    color:#fff;
    border:none;
    border-radius:7px;
    cursor:pointer;
}

button:hover{opacity:.9}
</style>
</head>

<body>

<div class="box">
<h1>Message Form</h1>

<form action="submit.php" method="post">
    <label>Nama Lengkap<span style="color:red">*</span></label>
    <input name="nama" placeholder="Masukkan nama lengkap">

    <label>Email <span style="color:red">*</span></label>
    <input name="email" placeholder="contoh: nama@email.com">

    <label>No. HP <span style="color:red">*</span></label>
    <input name="hp" placeholder="hanya angka, contoh: 08123456789">

    <label>Pesan <span style="color:red">*</span></label>
    <textarea name="pesan" placeholder="Tulis pesan atau pertanyaan Anda"></textarea>

<button>Kirim</button>
</form>
</div>

</body>
</html>