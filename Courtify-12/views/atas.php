<!doctype html><html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Courtify | Reservasi</title><link rel="stylesheet" href="style.css"></head>
<body><header><div><strong>COURT<i>IFY</i></strong>
<nav><a href="?r=reservasi">Reservasi</a><a href="?r=jadwal">Jam kosong</a></nav></div></header>
<div class="intro"><small>ADMIN  /  12 · MVC  &nbsp; + &nbsp; 08.00–22.00 WIB</small>
<h1><?=e($judul)?></h1></div>
<?php if(isset($_SESSION['pesan'])): ?><p class="note"><?=e($_SESSION['pesan'])?></p><?php unset($_SESSION['pesan']); endif ?>
