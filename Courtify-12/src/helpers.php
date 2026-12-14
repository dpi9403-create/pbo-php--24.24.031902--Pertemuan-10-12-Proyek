<?php
function e(mixed $v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function rupiah(int $v): string
{
    return 'Rp'.number_format($v,0,',','.');
}
function kembali(string $pesan): never
{
    $_SESSION['pesan'] = $pesan;
    header('Location: index.php?r=reservasi', true, 303);
    exit;
}
