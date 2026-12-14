<?php require __DIR__.'/atas.php'; ?>
<main><section class="wide"><form class="search" method="get">
<input type="hidden" name="r" value="jadwal"><input aria-label="Tanggal" type="date" name="tanggal" required value="<?=e($tanggal)?>">
<button>Tampilkan</button></form><p>Setiap kotak menunjukkan awal sesi satu jam dalam WIB. Hijau berarti kosong, abu-abu berarti terisi.</p>
<?php foreach ($lapangan as $l): ?>
<h3 style="margin-top:26px"><?=e($l['nama'])?></h3>
<div style="display:flex;flex-wrap:wrap;gap:7px">
<?php foreach(range(8,21) as $j): $isi = isset($terisi[$l['id']][$j]); ?>
<span style="padding:12px" class="<?=e($isi?'Terisi':'Tersedia')?>"><?=e(sprintf('%02d.00',$j).($isi?' ×':''))?></span>
<?php endforeach ?></div>
<?php endforeach ?></section></main></body></html>
