<?php
$u=user();
function form($a,$id=0,$x=''){return "<form method=post $x>".csrf()."<input type=hidden name=a value=$a><input type=hidden name=id value=$id>";}
function btn($a,$id,$label,$extra='',$cls=''){return form($a,$id,'class=inline').$extra."<button class='$cls'>$label</button></form>";}
function table($head,$rows){echo '<div class="card scroll"><table><tr><th>'.implode('<th>',$head).'</tr>';foreach($rows as $r)echo '<tr><td>'.implode('<td>',$r).'</tr>';echo $rows?'</table></div>':'</table><p>Belum ada data.</p></div>';}
function badge($s){$l=['pending'=>'Menunggu','confirmed'=>'Terkonfirmasi','playing'=>'Bermain','done'=>'Selesai','cancelled'=>'Batal','unpaid'=>'Belum bayar','waiting'=>'Dicek petugas','paid'=>'Lunas','rejected'=>'Ditolak'];return "<span class='badge $s'>{$l[$s]}</span>";}
const JOINED='SELECT b.*,u.code,p.method,p.status pay,p.proof IS NOT NULL has_proof FROM bookings b JOIN room_units u ON u.id=b.unit_id JOIN payments p ON p.booking_id=b.id';
$cats=q('SELECT * FROM room_categories ORDER BY id')->fetchAll();
$nav=!$u?['login'=>'Masuk','register'=>'Daftar']:($u['role']==='pelanggan'?['book'=>'Booking','history'=>'Riwayat']:['dashboard'=>'Jadwal','walkin'=>'Walk-in','verify'=>'Verifikasi']+($u['role']==='admin'?['units'=>'Ruangan & harga','users'=>'Karyawan','settings'=>'Pembayaran','report'=>'Laporan']:[]));
$staff=$u&&$u['role']!=='pelanggan';
?><!doctype html><html lang=id><head><meta charset=utf-8><meta name=viewport content="width=device-width,initial-scale=1"><title>Gaming Room</title><link rel=preconnect href=https://fonts.googleapis.com><link rel=stylesheet href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap"><link rel=stylesheet href="assets/style.css?v=5"></head><body class="<?=$staff?'staff':''?>">
<header><a class=logo href=index.php><i>▶</i>Gaming Room</a><button type=button class=burger aria-label="Buka menu" aria-expanded=false>☰</button><?php if($staff)echo '<p class=who>'.h($u['name']).'<small>'.h(ucfirst($u['role'])).'</small></p>';?><nav><?php foreach($nav as $k=>$v)echo "<a href='index.php?p=$k'".($p===$k?' class=on':'').">$v</a>";if($u)echo btn('logout',0,'Keluar','','ghost');?></nav></header><div class=page><main>
<?php if(!empty($_SESSION['flash'])){echo '<p class=flash role=status>'.h($_SESSION['flash']).'</p>';unset($_SESSION['flash']);}
switch($p){
case 'login':case 'register':
 $r=$p==='register';
 echo '<div class="card narrow"><h2>'.($r?'Buat akun':'Masuk').'</h2><p>'.($r?'Isi data di bawah untuk mulai booking.':'Gunakan email dan password akunmu.').'</p>'.form($p);
 if($r)echo '<label>Nama<input name=name required></label><label>Nomor HP<input name=phone required></label>';
 echo '<label>Email<input type=email name=email required></label><label>Password<input type=password name=password minlength=8 required></label><button>'.($r?'Daftar':'Masuk').'</button></form><p>'.($r?'Sudah punya akun? <a class=link href=index.php?p=login>Masuk</a>':'Belum punya akun? <a class=link href=index.php?p=register>Daftar</a>').'</p></div>';break;
case 'book':case 'walkin':
 $w=$p==='walkin';$w?need('admin','karyawan'):need('pelanggan');
 $cat=(int)get('cat',1);$date=get('date',date('Y-m-d'));$start=(int)get('start',max(9,min(23,(int)date('G')+($w?0:1))));$hours=(int)get('hours',1);
 echo '<h1>'.($w?'Transaksi walk-in':'Booking ruangan').'</h1><form class="card row"><h2 class=step>1. Pilih jadwal</h2>'."<input type=hidden name=p value=$p><label>Kategori<select name=cat>";
 foreach($cats as $c)echo "<option value={$c['id']}".($c['id']==$cat?' selected':'').'>'.h($c['name']).' – '.rp($c['price']).'/jam</option>';
 echo '</select></label><label>Tanggal<input type=date name=date value="'.h($date).'" min='.date('Y-m-d').'></label><label>Jam mulai<select name=start>';
 for($i=9;$i<24;$i++)echo "<option value=$i".($i===$start?' selected':'').">$i.00</option>";
 echo "</select></label><label>Durasi (jam)<input type=number name=hours min=1 max=15 value=$hours></label><button>Cek slot kosong</button></form>";
 $t=slot($date,$start,$hours);
 if(!$t){echo '<p class=flash>Jadwal tidak valid. Buka 09.00–24.00, maksimal 30 hari ke depan.</p>';break;}
 $free=array_column(freeUnits($cat,$t[0],$t[1]),'code','id');
 $price=array_column($cats,'price','id')[$cat]??0;
 echo '<div class=card>'.form($p==='walkin'?'walkin':'book')."<input type=hidden name=cat value=$cat><input type=hidden name=date value='".h($date)."'><input type=hidden name=start value=$start><input type=hidden name=hours value=$hours><h2 class=step>2. Pilih slot kosong · total ".rp($price*$hours).'</h2><div class=slots>';
 foreach(q('SELECT id,code FROM room_units WHERE category_id=? AND active=1 ORDER BY code',[$cat]) as $s)echo "<label class=slot><input type=radio name=unit value={$s['id']} required".(isset($free[$s['id']])?'':' disabled').'><span>'.h($s['code']).'<small>'.(isset($free[$s['id']])?'Kosong':'Terisi').'</small></span></label>';
 echo '</div><p class=picked>Belum ada slot dipilih.</p><h2 class=step>3. Data dan pembayaran</h2>';
 if($w)echo '<label>Nama pelanggan<input name=name required></label>';
 echo '<label>Pembayaran<select name=method><option value=qris>QRIS</option><option value=transfer>Transfer bank</option>'.($w?'<option value=tunai>Tunai (sudah diterima)</option>':'').'</select></label><button class=wide>Buat booking</button></form></div>';break;
case 'pay':
 $u=need('pelanggan','karyawan','admin');
 $b=q(JOINED.' WHERE b.id=?',[(int)get('id')])->fetch();
 if(!$b||($u['role']==='pelanggan'&&$b['user_id']!=$u['id'])){echo '<p>Booking tidak ditemukan.</p>';break;}
 $s=q('SELECT bank_name,account_number,account_holder,qris IS NOT NULL q FROM payment_settings WHERE id=1')->fetch();
 $open=$b['status']==='pending'&&in_array($b['pay'],['unpaid','rejected']);
 echo "<div class='card narrow pay'><h2>Booking #{$b['id']}</h2><dl>";
 foreach(['Ruangan'=>h($b['code']),'Tanggal'=>date('d/m/Y',strtotime($b['start_at'])),'Jam'=>date('H.i',strtotime($b['start_at'])).' – '.date('H.i',strtotime($b['end_at']))." ({$b['hours']} jam)",'Status booking'=>badge($b['status']),'Status bayar'=>badge($b['pay'])] as $k=>$v)echo "<div><dt>$k</dt><dd>$v</dd></div>";
 echo '</dl><div class=total>Total bayar<b>'.rp($b['total']).'</b></div>';
 if($open){
  echo '<h3><i>1</i>Bayar sesuai total</h3><div class=paybox>';
  if($b['method']==='qris')echo $s['q']?'Pindai QRIS ini<img class=qris src="index.php?p=file&t=qris" alt="Kode QRIS">':'QRIS belum diatur admin.';
  elseif($b['method']==='transfer')echo 'Transfer ke <b>'.h($s['bank_name']).'</b><strong>'.h($s['account_number']).'</strong>a.n. '.h($s['account_holder']);
  else echo 'Bayar tunai di kasir.';
  echo '</div>';
  if($u['role']==='pelanggan'){
   echo '<h3><i>2</i>Unggah bukti bayar</h3>';
   if($b['hold_until'])echo '<p class=deadline>Batas unggah pukul <b>'.date('H.i',strtotime($b['hold_until'])).'</b>. Lewat dari itu, slot dilepas.</p>';
   echo form('proof',$b['id'],'enctype=multipart/form-data').'<label>Foto bukti (JPG/PNG, maks. 2 MB)<input type=file name=proof accept="image/jpeg,image/png" required></label><button class=wide>Kirim bukti</button></form>'.form('cancel',$b['id']).'<button class="ghost dark wide">Batalkan booking</button></form>';
  }
 }elseif($b['pay']==='waiting')echo '<p class=deadline>Pembayaran sedang dicek petugas. Kamu tidak perlu bayar lagi.</p>';
 elseif($b['pay']==='paid')echo '<p class=deadline>Pembayaran lunas. Datang 10 menit sebelum jadwal.</p><a class="btn wide" href="index.php?p=ticket&id='.$b['id'].'">Lihat bukti booking</a>';
 echo '</div>';break;
case 'ticket':
 $u=need();
 $b=q('SELECT b.*,u.code,p.method,p.status pay,p.paid_at,c.phone FROM bookings b JOIN room_units u ON u.id=b.unit_id JOIN payments p ON p.booking_id=b.id LEFT JOIN users c ON c.id=b.user_id WHERE b.id=?',[(int)get('id')])->fetch();
 $isStaff=$u['role']!=='pelanggan';
 if(!$b||(!$isStaff&&$b['user_id']!=$u['id'])){echo '<p class=flash>Booking tidak ditemukan.</p>';break;}
 $valid=$b['pay']==='paid'&&in_array($b['status'],['confirmed','playing','done']);
 $day=substr($b['start_at'],0,10);
 echo "<div class='card narrow pay ticket'><h2>Bukti booking #{$b['id']}</h2>";
 if(!$valid){echo '<p class=flash>Belum berlaku: pembayaran belum lunas atau booking dibatalkan. '.badge($b['status']).' '.badge($b['pay']).'</p></div>';break;}
 echo '<dl>';
 $rows=['Nama'=>h($b['customer_name']),'Ruangan'=>h($b['code']),'Tanggal'=>date('d/m/Y',strtotime($day)),'Jam'=>date('H.i',strtotime($b['start_at'])).' – '.date('H.i',strtotime($b['end_at'])),'Total'=>rp($b['total']),'Pembayaran'=>strtoupper($b['method']).' '.badge($b['pay']),'Dikonfirmasi'=>$b['paid_at']?date('d/m/Y H.i',strtotime($b['paid_at'])):'-','Status'=>badge($b['status'])];
 if($isStaff)$rows['No. HP']=h($b['phone']?:'-');
 foreach($rows as $k=>$v)echo "<div><dt>$k</dt><dd>$v</dd></div>";
 echo '</dl>';
 if($isStaff){
  if($day!==date('Y-m-d'))echo '<p class=flash>Perhatian: jadwal booking ini bukan hari ini.</p>';
  $d="<input type=hidden name=date value='$day'>";
  if($b['status']==='confirmed'&&$day<=date('Y-m-d'))echo btn('status',$b['id'],'Sedang bermain',$d.'<input type=hidden name=to value=playing>');
  if($b['status']==='playing')echo btn('status',$b['id'],'Selesai bermain',$d.'<input type=hidden name=to value=done>');
 }else echo "<div id=qr data-id={$b['id']}></div><p class=center>Tunjukkan QR ini ke kasir.</p><button type=button class=wide onclick=print()>Cetak / simpan PDF</button><script src=https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js></script><script>var q=document.getElementById('qr');if(window.QRCode)new QRCode(q,{text:new URL('index.php?p=ticket&id='+q.dataset.id,location.href).href,width:200,height:200});else q.textContent='QR gagal dimuat. Sebutkan nomor booking ke kasir.'</script>";
 echo '</div>';break;
case 'history':
 $u=need('pelanggan');$rows=[];
 foreach(q(JOINED.' WHERE b.user_id=? ORDER BY b.id DESC',[$u['id']]) as $b)$rows[]=["<a href='index.php?p=pay&id={$b['id']}'>#{$b['id']}</a>",h($b['code']),date('d/m H.i',strtotime($b['start_at']))." ({$b['hours']} jam)",rp($b['total']),badge($b['status']),badge($b['pay']),$b['pay']==='paid'&&$b['status']!=='cancelled'?"<a href='index.php?p=ticket&id={$b['id']}'>Lihat bukti</a>":'-'];
 echo '<h1>Riwayat booking</h1>';table(['No','Unit','Jadwal','Total','Status','Bayar','Bukti booking'],$rows);break;
case 'dashboard':
 $u=need('admin','karyawan');$date=get('date',date('Y-m-d'));$rows=[];
 foreach(q(JOINED.' WHERE DATE(b.start_at)=? ORDER BY b.start_at,u.code',[$date]) as $b){
  $act='';$d="<input type=hidden name=date value='".h($date)."'>";
  $go=fn($to,$l)=>btn('status',$b['id'],$l,$d."<input type=hidden name=to value=$to>");
  if($b['status']==='confirmed'&&$b['pay']==='paid')$act=substr($b['start_at'],0,10)<=date('Y-m-d')?$go('playing','Sedang bermain'):'<small>Menunggu jadwal</small>';
  if($b['status']==='playing')$act=$go('done','Selesai bermain');
  if(in_array($b['status'],['pending','confirmed'])&&$b['pay']!=='paid')$act.=$go('cancelled','Batalkan');
  $rows[]=["#{$b['id']}",date('H.i',strtotime($b['start_at'])).'–'.date('H.i',strtotime($b['end_at'])),h($b['code']),h($b['customer_name']),$b['type'],badge($b['status']),badge($b['pay']),$act];
 }
 $st=q("SELECT COUNT(*) n,COALESCE(SUM(b.status='playing'),0) play,COALESCE(SUM(p.status='waiting' AND b.status<>'cancelled'),0) wait,COALESCE(SUM(IF(p.status='paid',b.total,0)),0) money FROM bookings b JOIN payments p ON p.booking_id=b.id WHERE DATE(b.start_at)=?",[$date])->fetch();
 echo '<h1>Jadwal rental</h1><p class=sub>Halo '.h($u['name']).', ini ringkasan tanggal '.h($date).'.</p><div class=stats>';
 $u=user();
 foreach(['Total booking'=>(int)$st['n'],'Sedang bermain'=>(int)$st['play'],'Menunggu verifikasi'=>(int)$st['wait']]+($u['role']==='admin'?['Pendapatan lunas'=>rp($st['money'])]:[]) as $l=>$v)echo "<div class='card tilt stat'>$l<b>$v</b></div>";
 echo '</div><form class="row card"><input type=hidden name=p value=dashboard><label>Tanggal<input type=date name=date value="'.h($date).'"></label><button>Lihat</button></form>';table(['No','Jam','Unit','Pelanggan','Jenis','Status','Bayar','Aksi'],$rows);
 $next=[];foreach(q(JOINED." WHERE DATE(b.start_at)>? AND b.status<>'cancelled' ORDER BY b.start_at,u.code",[date('Y-m-d')]) as $b){$d=substr($b['start_at'],0,10);$next[]=["#{$b['id']}","<a href='index.php?p=dashboard&date=$d'>".date('d/m/Y',strtotime($d)).'</a>',date('H.i',strtotime($b['start_at'])).'–'.date('H.i',strtotime($b['end_at'])),h($b['code']),h($b['customer_name']),$b['type'],badge($b['status']),badge($b['pay'])];}
 echo '<h2>Booking mendatang (besok dan seterusnya)</h2>';table(['No','Tanggal','Jam','Unit','Pelanggan','Jenis','Status','Bayar'],$next);break;
case 'verify':
 need('admin','karyawan');$rows=[];
 foreach(q(JOINED." WHERE p.status='waiting' AND b.status<>'cancelled' ORDER BY b.start_at") as $b)$rows[]=["#{$b['id']}",h($b['customer_name']),$b['method'],rp($b['total']),$b['has_proof']?"<a target=_blank href='index.php?p=file&id={$b['id']}'>Lihat bukti</a>":'Cek mutasi',btn('verify',$b['id'],'Terima','<input type=hidden name=result value=ok>').btn('verify',$b['id'],'Tolak','<input type=hidden name=result value=no>','ghost dark')];
 echo '<h1>Verifikasi pembayaran</h1><p>Cocokkan dengan mutasi rekening sebelum menerima.</p>';table(['No','Pelanggan','Metode','Jumlah','Bukti','Aksi'],$rows);break;
case 'units':
 need('admin');echo '<h1>Ruangan & harga</h1>';
 foreach($cats as $c){echo '<div class=card>'.form('category',$c['id'],'class=row')."<label>Kategori<input name=name value='".h($c['name'])."'></label><label>Fasilitas<input name=description value='".h($c['description'])."'></label><label>Harga/jam<input type=number name=price value={$c['price']}></label><button>Simpan</button></form><p>";
  foreach(q('SELECT * FROM room_units WHERE category_id=? ORDER BY code',[$c['id']]) as $s)echo btn('unittoggle',$s['id'],h($s['code']).($s['active']?'':' (nonaktif)'),'',$s['active']?'chip':'chip off');
  echo '</p>'.form('unit',$c['id'],'class=row').'<label>Unit baru<input name=code required></label><button>Tambah</button></form></div>';}break;
case 'users':
 need('admin');$rows=[];
 foreach(q("SELECT * FROM users WHERE role<>'pelanggan'") as $s)$rows[]=[h($s['name']),h($s['email']),$s['role'],btn('reset',$s['id'],'Ganti password','<input type=password name=password placeholder="Password baru" required minlength=8>').($s['role']==='karyawan'?btn('toggle',$s['id'],$s['active']?'Nonaktifkan':'Aktifkan','','ghost dark'):'')];
 echo '<h1>Akun karyawan</h1><div class=card>'.form('staff',0,'class=row').'<label>Nama<input name=name required></label><label>Email<input type=email name=email required></label><label>Password<input type=password name=password minlength=8 required></label><button>Tambah karyawan</button></form></div>';table(['Nama','Email','Peran','Aksi'],$rows);break;
case 'settings':
 need('admin');$s=q('SELECT bank_name,account_number,account_holder FROM payment_settings WHERE id=1')->fetch();
 echo '<div class="card narrow"><h2>Pengaturan pembayaran</h2>'.form('settings',0,'enctype=multipart/form-data')."<label>Bank<input name=bank value='".h($s['bank_name'])."'></label><label>No. rekening<input name=number value='".h($s['account_number'])."'></label><label>Atas nama<input name=holder value='".h($s['account_holder'])."'></label><label>Gambar QRIS<input type=file name=qris accept='image/jpeg,image/png'></label><button>Simpan</button></form></div>";break;
case 'report':
 need('admin');$from=get('from',date('Y-m-01'));$to=get('to',date('Y-m-d',strtotime('+30 days')));$rows=[];$sum=0;
 foreach(q(JOINED.' WHERE DATE(b.start_at) BETWEEN ? AND ? ORDER BY b.start_at DESC',[$from,$to]) as $b){if($b['pay']==='paid')$sum+=$b['total'];$rows[]=["#{$b['id']}",date('d/m H.i',strtotime($b['start_at'])),h($b['code']),h($b['customer_name']),$b['type'],$b['method'],rp($b['total']),badge($b['status']),badge($b['pay'])];}
 echo "<h1>Laporan</h1><form class='row card'><input type=hidden name=p value=report><label>Dari<input type=date name=from value='".h($from)."'></label><label>Sampai<input type=date name=to value='".h($to)."'></label><button>Tampilkan</button></form><div class=card>Pendapatan lunas<br><b class=big>".rp($sum).'</b></div>';
 table(['No','Jadwal','Unit','Pelanggan','Jenis','Metode','Total','Status','Bayar'],$rows);
 echo '<h2>Aktivitas terakhir</h2>';$l=[];foreach(q('SELECT * FROM activity_logs ORDER BY id DESC LIMIT 50') as $x)$l[]=[$x['created_at'],h($x['user_id']),h($x['action']),h($x['detail']),h($x['ip'])];table(['Waktu','User','Aksi','Detail','IP'],$l);break;
default:
 $go='index.php?p='.($u?($staff?'dashboard':'book'):'register');
 echo '<section class=hero><div class=copy><h1>Main lebih seru<br>di ruang <em>pilihanmu</em></h1><p>Cek slot kosong, booking PS4 atau PS5 per jam, lalu bayar lewat QRIS atau transfer.</p><a class=btn href="'.$go.'">'.($u?'Buka aplikasi':'Booking sekarang').'</a> <a class="btn ghost" href=#ruangan>Lihat ruangan</a> <a class="btn ghost" href=#rules>Lihat rules</a></div>';
 echo '<div class=stage aria-hidden=true><div class=orb></div><div class=panel><p>Pilihan ruangan<small>Buka 09.00–24.00</small></p><div class=mini><span>Reguler<b>20</b></span><span>VIP<b>10</b></span><span>Suite<b>5</b></span></div><svg viewBox="0 0 300 100"><path class=area d="M0 90C40 80 50 45 90 55S140 75 175 45 240 50 300 8V100H0Z"/><path class=line d="M0 90C40 80 50 45 90 55S140 75 175 45 240 50 300 8"/></svg><div class=keys><i>△</i><i>○</i><i>✕</i><i>□</i></div></div></div></section><section class=rooms id=ruangan>';
 foreach($cats as $k=>$c)echo '<article class="card tilt room"><span class=icon>'.['<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 7h10a5 5 0 0 1 5 5.5c0 6-4 7-6 2.5H8c-2 4.500-6 3.500-6-2.500A5 5 0 0 1 7 7Z"/><path d="M8 9.500v4M6 11.500h4M15.500 10.500h.01M18 12.500h.01"/></svg>','<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 11V7a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v4"/><path d="M3 11a2 2 0 0 1 2 2v1h14v-1a2 2 0 1 1 3 1.700V18H2v-3.300A2 2 0 0 1 3 11ZM5 18v2M19 18v2"/></svg>','<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.500"/><path d="M2.500 20c0-4 3-6 6.500-6s6.500 2 6.500 6M16 4.500a3.500 3.500 0 0 1 0 7M18 14.500c2.300.8 3.500 2.700 3.500 5.500"/></svg>'][$k%3].'</span><h2>'.h($c['name']).'</h2><p>'.h($c['description']).'</p><p><b class=big>'.rp($c['price']).'</b> /jam</p><a class=btn href="'.($staff?'index.php?p=walkin':($u?'index.php?p=book':'index.php?p=register')).'&cat='.$c['id'].'">Pilih ruangan</a></article>';
 echo '</section>';
 echo '<section id=rules class=rules><h2>Aturan ruangan</h2><div><article class="rule no"><span>Dilarang</span><b>Memindahkan sofa</b><p>Sofa dan perabot tetap di tempatnya.</p></article><article class="rule no"><span>Denda Rp500.000</span><b>Merokok atau vape</b><p>Berlaku di semua ruangan ber-AC.</p></article><article class="rule no"><span>Dilarang</span><b>Makanan dari luar</b><p>Jaga ruangan tetap bersih.</p></article><article class="rule no"><span>Dilarang</span><b>Judi dan taruhan</b><p>Main untuk seru-seruan saja.</p></article><article class="rule ok"><span>Sebelum main</span><b>Cek alat</b><p>Segera lapor jika ada yang sudah rusak.</p></article><article class="rule ok"><span>Jadwal</span><b>Datang 10 menit awal</b><p>Terlambat tidak menambah waktu sewa.</p></article><article class="rule ok"><span>Tambah waktu</span><b>Lapor ke kasir</b><p>Bisa selama slot masih kosong.</p></article><article class="rule ok"><span>Suite</span><b>Maksimal 10 orang</b><p>Jaga volume suara.</p></article><article class="rule ok"><span>Pribadi</span><b>Jaga barangmu</b><p>Barang bawaan jadi tanggung jawab sendiri.</p></article></div></section>';
 echo '<h2>Denda kerusakan</h2>';table(['Barang','Denda maksimal (ganti unit)'],[['Stik PS4','Rp1.000.000'],['Stik PS5 (DualSense)','Rp1.300.000'],['Konsol PS4','Rp4.000.000'],['Konsol PS5','Rp9.000.000'],['Konsol PS5 Pro','Rp14.000.000'],['Nintendo Switch','Rp5.000.000'],['TV 55–65 inci','Rp9.000.000'],['Soundbar','Rp2.000.000'],['Sofa','Rp3.000.000'],['Unit AC','Rp5.000.000'],['Kabel HDMI / charger','Rp200.000']]);
 echo '<p class=sub>Kerusakan ringan dikenai biaya servis sesuai nota, tidak melebihi nilai di atas.</p>';
}
?></main><footer><div><b>Gaming Room</b><p>Booking PS4 dan PS5 per jam, online atau langsung di tempat.</p></div><div><b>Jam buka</b><p>Setiap hari<br>09.00–24.00</p></div><div><b>Ruangan</b><p><?php foreach($cats as $c)echo h($c['name']).'<br>';?></p></div><div><b>Pembayaran</b><p>QRIS<br>Transfer bank<br>Tunai (walk-in)</p></div><small>© <?=date('Y')?> Gaming Room</small></footer></div><script src="assets/ui.js?v=3"></script></body></html>