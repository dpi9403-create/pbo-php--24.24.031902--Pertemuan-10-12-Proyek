<?php require __DIR__.'/atas.php'; ?>
<main><section><h2>Daftar reservasi</h2>
<form class="search" method="get">
<input name="q" aria-label="Cari" placeholder="Nama pemesan atau lapangan" value="<?=e($q)?>">
<button>Cari</button><a href="?r=reservasi">Reset</a></form>
<?php if (!$daftar): ?><p>Tidak ada reservasi yang cocok.</p><?php endif ?>
<?php foreach ($daftar as $p): ?>
<article><div><small><?=e($p['lapangan'])?> · <?=e(date('d/m/Y',strtotime($p['tanggal'])))?></small>
<h3><?=e($p['pemesan'])?></h3>
<b><?=e(sprintf('%02d.00 – %02d.00',$p['jam'],$p['jam']+$p['durasi']))?></b> WIB
</div><div class="right"><span class="Tersedia"><?=e(rupiah($p['durasi']*$p['tarif']))?></span>
<form method="post" action="?r=hapus" onsubmit="return confirm('Hapus reservasi ini?')">
<input type="hidden" name="token" value="<?=e($_SESSION['token'])?>">
<input type="hidden" name="id" value="<?=e($p['id'])?>">
<a href="?r=reservasi&amp;id=<?=e($p['id'])?>#form">Ubah</a>
<button class="danger">Hapus</button></form></div></article>
<?php endforeach ?></section>
<section id="form"><h2><?=e($edit ? 'Ubah reservasi' : 'Reservasi baru')?></h2>
<form method="post" action="?r=simpan">
<input type="hidden" name="token" value="<?=e($_SESSION['token'])?>">
<input type="hidden" name="id" value="<?=e($edit['id']??0)?>">
<label>Nama pemesan<input name="pemesan" required maxlength="100" value="<?=e($edit['pemesan']??'')?>"></label>
<label>Lapangan<select name="lapangan_id" id="court">
<?php foreach ($lapangan as $l): ?>
<option data-price="<?=e($l['tarif'])?>" value="<?=e($l['id'])?>" <?=e($l['id']==($edit['lapangan_id']??0)?'selected':'')?>><?=e($l['nama'].' · '.rupiah($l['tarif']).'/jam')?></option>
<?php endforeach ?></select></label>
<label>Tanggal bermain<input type="date" name="tanggal" required value="<?=e($edit['tanggal']??date('Y-m-d'))?>"></label>
<label>Jam mulai (WIB)<select name="jam">
<?php foreach(range(8,21) as $j): ?><option value="<?=e($j)?>" <?=e($j==($edit['jam']??8)?'selected':'')?>><?=e(sprintf('%02d.00',$j))?></option><?php endforeach ?>
</select></label>
<label>Durasi (jam)<input type="number" id="hours" name="durasi" min="1" max="14" required value="<?=e($edit['durasi']??1)?>"></label>
<p class="total">Total sewa <b id="total"></b></p>
<button>Simpan reservasi</button> <?php if($edit): ?><a href="?r=reservasi">Batal</a><?php endif ?>
</form></section></main>
<script>
const court=document.querySelector('#court'), hours=document.querySelector('#hours');
function hitung(){
 document.querySelector('#total').textContent='Rp'+(Number(court.selectedOptions[0].dataset.price)*Number(hours.value)).toLocaleString('id-ID');
}
document.addEventListener('input',hitung); hitung();
</script></body></html>
