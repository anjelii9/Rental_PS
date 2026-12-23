<?php
require __DIR__.'/lib.php';
expire();
ob_start();
$p=get('p','home');
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!hash_equals($_SESSION['csrf']??'',in('csrf'))||!isset($_SESSION['csrf'])){http_response_code(400);exit('Sesi formulir tidak valid. Muat ulang halaman (maks. upload 2 MB).');}
 $a=in('a');$id=(int)in('id');
 if($a==='register'){
  $mail=strtolower(in('email'));$pw=$_POST['password']??'';
  if(!filter_var($mail,FILTER_VALIDATE_EMAIL)||strlen(in('name'))<2||strlen(in('name'))>80||!preg_match('/^[0-9+]{9,15}$/',in('phone'))||strlen($pw)<8)go('register','Periksa isian: nama, email, nomor HP (9–15 angka), password min. 8 karakter.');
  if(q('SELECT id FROM users WHERE email=?',[$mail])->fetch())go('register','Email sudah terdaftar.');
  q('INSERT INTO users(name,email,phone,password) VALUES(?,?,?,?)',[in('name'),$mail,in('phone'),password_hash($pw,PASSWORD_DEFAULT)]);
  go('login','Akun dibuat. Silakan login.');
 }
 if($a==='login'){
  $mail=substr(strtolower(in('email')),0,120);
  if(q("SELECT COUNT(*) FROM activity_logs WHERE action='login_gagal' AND detail=? AND created_at>?",[$mail,date('Y-m-d H:i:s',time()-900)])->fetchColumn()>=5)go('login','Terlalu banyak percobaan. Tunggu 15 menit.');
  $u=q('SELECT * FROM users WHERE email=? AND active=1',[$mail])->fetch();
  if(!$u||!password_verify($_POST['password']??'',$u['password'])){logact('login_gagal',$mail);go('login','Email atau password salah.');}
  session_regenerate_id(true);$_SESSION['uid']=$u['id'];logact('login');
  if(!empty($_SESSION['back'])){$to=$_SESSION['back'];unset($_SESSION['back']);go($to);}
  go($u['role']==='pelanggan'?'book':'dashboard');
 }
 if($a==='logout'){session_destroy();header('Location: index.php');exit;}
 if($a==='book'||$a==='walkin'){
  $w=$a==='walkin';$u=$w?need('admin','karyawan'):need('pelanggan');
  $back=$w?'walkin':'book';
  $t=slot(in('date'),(int)in('start'),(int)in('hours'));$m=in('method');
  $name=$w?in('name'):$u['name'];
  if(!$t||strlen($name)<2||strlen($name)>80||!in_array($m,$w?['qris','transfer','tunai']:['qris','transfer'],true))go($back,'Data booking tidak valid.');
  $new=createBooking($w?'walkin':'online',$name,$w?null:$u['id'],(int)in('unit'),$t[0],$t[1],(int)in('hours'),$m);
  if(!$new){
   $alt=array_column(freeUnits((int)in('cat'),$t[0],$t[1]),'code');
   go($back,'Slot itu tidak tersedia. '.($alt?'Alternatif kosong: '.implode(', ',array_slice($alt,0,6)):'Kategori ini penuh di jam tersebut.'));
  }
  if($w&&$m==='tunai')go('dashboard&date='.in('date'),"Transaksi #$new dibuat.");
  go("pay&id=$new");
 }
 if($a==='proof'||$a==='cancel'){
  $u=need('pelanggan');
  $b=q("SELECT b.*,p.status pay FROM bookings b JOIN payments p ON p.booking_id=b.id WHERE b.id=? AND b.user_id=? AND b.status='pending' AND p.status IN('unpaid','rejected')",[$id,$u['id']])->fetch();
  if(!$b)go('history','Booking tidak bisa diubah.');
  if($a==='cancel'){setStatus($id,'cancelled');go('history','Booking dibatalkan.');}
  $f=image('proof');if(!$f)go("pay&id=$id",'Unggah JPG/PNG maksimal 2 MB.');
  q("UPDATE payments SET proof=?,proof_mime=?,status='waiting' WHERE booking_id=?",[$f[0],$f[1],$id]);
  q('UPDATE bookings SET hold_until=NULL WHERE id=?',[$id]);
  logact('bukti_diunggah',"#$id");go('history','Bukti terkirim, menunggu verifikasi petugas.');
 }
 if($a==='verify'){
  need('admin','karyawan');$ok=in('result')==='ok';
  $b=q("SELECT b.* FROM bookings b JOIN payments p ON p.booking_id=b.id WHERE b.id=? AND b.status<>'cancelled' AND p.status='waiting'",[$id])->fetch();
  if(!$b)go('verify','Data sudah berubah.');
  q('UPDATE payments SET status=?,verified_by=?,paid_at=? WHERE booking_id=?',[$ok?'paid':'rejected',$_SESSION['uid'],$ok?date('Y-m-d H:i:s'):null,$id]);
  if($ok&&$b['status']==='pending')setStatus($id,'confirmed');
  if(!$ok&&$b['type']==='online')q('UPDATE bookings SET hold_until=? WHERE id=?',[date('Y-m-d H:i:s',time()+3600),$id]);
  logact($ok?'bayar_diterima':'bayar_ditolak',"#$id");go('verify','Tersimpan.');
 }
 if($a==='status'){
  need('admin','karyawan');$to=in('to');
  $b=q('SELECT b.status,b.start_at,p.status pay FROM bookings b JOIN payments p ON p.booking_id=b.id WHERE b.id=?',[$id])->fetch();
  $ok=$b&&(($to==='playing'&&$b['status']==='confirmed'&&$b['pay']==='paid'&&substr($b['start_at'],0,10)<=date('Y-m-d'))||($to==='done'&&$b['status']==='playing')||($to==='cancelled'&&in_array($b['status'],['pending','confirmed'])&&$b['pay']!=='paid'));
  if($ok){setStatus($id,$to);logact('status',"#$id $to");}
  go('dashboard&date='.urlencode(in('date')),$ok?'Status diperbarui.':'Perubahan status tidak diizinkan.');
 }
 need('admin');
 if($a==='staff'){
  $mail=strtolower(in('email'));$pw=$_POST['password']??'';
  if(!filter_var($mail,FILTER_VALIDATE_EMAIL)||!in('name')||strlen($pw)<8||q('SELECT id FROM users WHERE email=?',[$mail])->fetch())go('users','Data tidak valid atau email sudah dipakai.');
  q("INSERT INTO users(name,email,password,role) VALUES(?,?,?,'karyawan')",[substr(in('name'),0,80),$mail,password_hash($pw,PASSWORD_DEFAULT)]);
 }elseif($a==='toggle'){q("UPDATE users SET active=1-active WHERE id=? AND role='karyawan'",[$id]);
 }elseif($a==='reset'){
  if(strlen($_POST['password']??'')<8)go('users','Password min. 8 karakter.');
  q("UPDATE users SET password=? WHERE id=? AND role<>'pelanggan'",[password_hash($_POST['password'],PASSWORD_DEFAULT),$id]);
 }elseif($a==='category'){
  if((int)in('price')<1000||!in('name'))go('units','Nama dan harga wajib valid.');
  q('UPDATE room_categories SET name=?,description=?,price=? WHERE id=?',[in('name'),in('description'),(int)in('price'),$id]);
 }elseif($a==='unit'){
  if(!in('code')||q('SELECT id FROM room_units WHERE code=?',[in('code')])->fetch())go('units','Kode unit kosong atau sudah ada.');
  q('INSERT INTO room_units(category_id,code) VALUES(?,?)',[$id,substr(in('code'),0,30)]);
 }elseif($a==='unittoggle'){q('UPDATE room_units SET active=1-active WHERE id=?',[$id]);
 }elseif($a==='settings'){
  q('UPDATE payment_settings SET bank_name=?,account_number=?,account_holder=? WHERE id=1',[in('bank'),in('number'),in('holder')]);
  if($f=image('qris'))q('UPDATE payment_settings SET qris=?,qris_mime=? WHERE id=1',$f);
 }else go('home');
 logact('admin_'.$a,"#$id");
 go(['staff'=>'users','toggle'=>'users','reset'=>'users','settings'=>'settings'][$a]??'units','Tersimpan.');
}
if($p==='file'){
 $u=need();$f=null;
 if(get('t')==='qris')$f=q('SELECT qris d,qris_mime m FROM payment_settings WHERE id=1')->fetch();
 else{$f=q('SELECT p.proof d,p.proof_mime m,b.user_id FROM payments p JOIN bookings b ON b.id=p.booking_id WHERE b.id=?',[(int)get('id')])->fetch();
  if($f&&$u['role']==='pelanggan'&&$f['user_id']!=$u['id'])$f=null;}
 if(!$f||!$f['d']){http_response_code(404);exit;}
 header('Content-Type: '.$f['m']);header('Cache-Control: private, no-store');echo $f['d'];exit;
}
if($p==='ticket'&&!user()){$_SESSION['back']='ticket&id='.(int)get('id');go('login','Login untuk membuka bukti booking.');}
require __DIR__.'/pages.php';