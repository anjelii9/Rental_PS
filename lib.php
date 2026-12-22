<?php
require __DIR__.'/config.php';
date_default_timezone_set('Asia/Jakarta');
ini_set('session.use_strict_mode','1');
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])]);
session_start();
header('X-Frame-Options: DENY'); header('X-Content-Type-Options: nosniff');
$db=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
function q($s,$a=[]){global $db;$t=$db->prepare($s);$t->execute($a);return $t;}
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function rp($n){return 'Rp'.number_format((int)$n,0,',','.');}
function in($k){return is_string($_POST[$k]??null)?trim($_POST[$k]):'';}
function get($k,$d=''){return is_string($_GET[$k]??null)?$_GET[$k]:$d;}
function go($p,$m=''){if($m)$_SESSION['flash']=$m;header("Location: index.php?p=$p");exit;}
function csrf(){$_SESSION['csrf']??=bin2hex(random_bytes(32));return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';}
function user(){static $u=false;if($u===false){$u=isset($_SESSION['uid'])?q('SELECT * FROM users WHERE id=? AND active=1',[$_SESSION['uid']])->fetch():null;}return $u?:null;}
function need(...$r){$u=user();if(!$u)go('login','Silakan login dulu.');if($r&&!in_array($u['role'],$r,true)){http_response_code(403);exit('Akses ditolak');}return $u;}
function logact($a,$d=''){q('INSERT INTO activity_logs(user_id,action,detail,ip,created_at) VALUES(?,?,?,?,?)',[$_SESSION['uid']??null,$a,substr($d,0,190),$_SERVER['REMOTE_ADDR']??'',date('Y-m-d H:i:s')]);}
function setStatus($id,$s){q('UPDATE bookings SET status=? WHERE id=?',[$s,$id]);q('INSERT INTO booking_status_logs(booking_id,status,user_id) VALUES(?,?,?)',[$id,$s,$_SESSION['uid']??null]);}
function expire(){q("UPDATE bookings SET status='cancelled' WHERE status='pending' AND hold_until<?",[date('Y-m-d H:i:s')]);}
// Jadwal: buka 09.00-24.00, per jam penuh, maksimal 30 hari ke depan
function slot($date,$start,$hours){
 $d=DateTime::createFromFormat('!Y-m-d',$date);
 if(!$d||$d->format('Y-m-d')!==$date||$start<9||$hours<1||$start+$hours>24)return null;
 $s=(clone $d)->setTime($start,0);$e=(clone $s)->modify("+$hours hours");
 if($s<new DateTime(date('Y-m-d H:00:00'))||$d>new DateTime('+30 days'))return null;
 return [$s->format('Y-m-d H:i:s'),$e->format('Y-m-d H:i:s')];
}
function freeUnits($cat,$s,$e){return q("SELECT u.id,u.code FROM room_units u WHERE u.category_id=? AND u.active=1 AND NOT EXISTS(SELECT 1 FROM bookings b WHERE b.unit_id=u.id AND b.status<>'cancelled' AND b.start_at<? AND b.end_at>?) ORDER BY u.code",[$cat,$e,$s])->fetchAll();}
function createBooking($type,$name,$uid,$unit,$s,$e,$hours,$method){
 global $db;$db->beginTransaction();
 // kunci baris unit supaya dua orang tidak bisa memesan bersamaan
 $u=q('SELECT u.id,u.category_id,c.price FROM room_units u JOIN room_categories c ON c.id=u.category_id WHERE u.id=? AND u.active=1 FOR UPDATE',[$unit])->fetch();
 if(!$u||q("SELECT id FROM bookings WHERE unit_id=? AND status<>'cancelled' AND start_at<? AND end_at>? FOR UPDATE",[$unit,$e,$s])->fetch()){$db->rollBack();return null;}
 $total=$u['price']*$hours;$cash=$type==='walkin'&&$method==='tunai';
 $status=$cash?'confirmed':'pending';
 q('INSERT INTO bookings(user_id,customer_name,unit_id,type,start_at,end_at,hours,price_per_hour,total,status,hold_until,created_by) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)',[$uid,$name,$unit,$type,$s,$e,$hours,$u['price'],$total,$status,$type==='online'?date('Y-m-d H:i:s',time()+3600):null,$_SESSION['uid']]);
 $id=$db->lastInsertId();
 q('INSERT INTO payments(booking_id,method,amount,status,verified_by,paid_at) VALUES(?,?,?,?,?,?)',[$id,$method,$total,$cash?'paid':($type==='walkin'?'waiting':'unpaid'),$cash?$_SESSION['uid']:null,$cash?date('Y-m-d H:i:s'):null]);
 setStatus($id,$status);logact('booking_dibuat',"#$id $type");$db->commit();return $id;
}
function image($k){
 $f=$_FILES[$k]??null;
 if(!$f||$f['error']!==UPLOAD_ERR_OK||$f['size']>2*1024*1024)return null;
 $m=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
 if(!in_array($m,['image/jpeg','image/png'],true)||!getimagesize($f['tmp_name']))return null;
 return [file_get_contents($f['tmp_name']),$m];
}
