<?php
header('Content-Type: application/json');
session_start();
require_once __DIR__.'/../config/db.php';

function respond($data, $code=200){ http_response_code($code); echo json_encode($data); exit; }
function requireCsrf(){
  $expected=$_SESSION['csrf_token']??''; $given=$_SERVER['HTTP_X_CSRF_TOKEN']??'';
  if($expected===''||!hash_equals($expected,$given)) respond(['success'=>false,'message'=>'Your session has expired. Refresh the page and try again.'],403);
}
function recordAttempt($pdo,$user,$event,$reason=null,$reservation=null,$status=200,$message=null,$key=null,$hash=null,$scheduleHash=null){
  $ip=$_SERVER['REMOTE_ADDR']??''; $ipHash=$ip!==''?hash('sha256',$ip):null;
  $q=$pdo->prepare('INSERT INTO booking_attempts(user_id,idempotency_key,request_hash,reservation_id,event_type,reason,http_status,response_message,ip_hash,schedule_hash) VALUES(?,?,?,?,?,?,?,?,?,?)');
  $q->execute([$user,$key,$hash,$reservation,$event,$reason,$status,$message,$ipHash,$scheduleHash]);
}
function settings($pdo){$out=[];foreach($pdo->query('SELECT setting_key,setting_value FROM booking_security_settings') as $row)$out[$row['setting_key']]=(int)$row['setting_value'];return $out;}
function validDate($date){
  $d=DateTime::createFromFormat('!Y-m-d',$date);
  return $d && $d->format('Y-m-d')===$date;
}
function validTime($time){return (bool)preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/',$time);}
function futureStart($date,$time){
  $zone=new DateTimeZone('Asia/Manila');
  $start=DateTimeImmutable::createFromFormat('!Y-m-d H:i',$date.' '.$time,$zone);
  return $start && $start>new DateTimeImmutable('now',$zone);
}
function conflict($pdo,$truck,$start,$startTime,$end,$endTime,$ignore=0){
  $q=$pdo->prepare("SELECT COUNT(*) FROM reservations WHERE truck_id=? AND id<>? AND status IN ('Pending','Approved','Rented','Overdue') AND TIMESTAMP(start_date,start_time)<TIMESTAMP(?,?) AND TIMESTAMP(end_date,end_time)>TIMESTAMP(?,?)");
  $q->execute([$truck,$ignore,$end,$endTime,$start,$startTime]); return (int)$q->fetchColumn()>0;
}
function notifyUser($pdo,$user,$event,$title,$message,$reservation=null){
  $q=$pdo->prepare('INSERT INTO notifications(user_id,event_type,title,message,reservation_id) VALUES(?,?,?,?,?)');
  $q->execute([$user,$event,$title,$message,$reservation]);
}
function notifyAdmins($pdo,$event,$title,$message,$reservation=null){
  $q=$pdo->prepare("INSERT INTO notifications(user_id,event_type,title,message,reservation_id) SELECT id,?,?,?,? FROM users WHERE role='admin'");
  $q->execute([$event,$title,$message,$reservation]);
}
$action=strtolower(trim($_POST['action']??$_GET['action']??''));

if($action==='check'){
  if(empty($_SESSION['user_id'])) respond(['success'=>false,'message'=>'Please log in.'],401);
  $truck=(int)($_GET['truck_id']??0); $start=trim($_GET['start_date']??''); $end=trim($_GET['end_date']??'');$startTime=trim($_GET['start_time']??'');$endTime=trim($_GET['end_time']??'');
  if($truck<1||!validDate($start)||!validDate($end)||!validTime($startTime)||!validTime($endTime)||$start>$end||($start===$end&&$startTime>=$endTime)) respond(['success'=>false,'message'=>'Enter valid start and end dates and times.'],422);
  if(!futureStart($start,$startTime)) respond(['success'=>false,'message'=>'Reservation start date and time must be in the future.'],422);
  $q=$pdo->prepare('SELECT status FROM trucks WHERE id=?'); $q->execute([$truck]); $t=$q->fetch();
  respond(['success'=>true,'available'=>($t && $t['status']!=='Maintenance' && !conflict($pdo,$truck,$start,$startTime,$end,$endTime))]);
}
if(empty($_SESSION['user_id'])) respond(['success'=>false,'message'=>'Please log in.'],401);
$role=$_SESSION['role']??''; $user=(int)$_SESSION['user_id'];

if(in_array($action,['create','cancel','cancel_mine','approve','reject','rent','return','review_attempt','restrict_user','restore_user'],true)) requireCsrf();

if($action==='abuse_summary'||$action==='abuse_events'){
  if($role!=='admin') respond(['success'=>false,'message'=>'Admin access required.'],403);
  $stats=[];
  foreach(['Total attempts'=>'1=1','Duplicate attempts'=>"event_type='duplicate'",'Conflicting attempts'=>"event_type IN ('conflict','unavailable')",'Suspicious activity'=>"event_type IN ('rate_limited','cancel_attempt','invalid')"] as $label=>$where){$stats[$label]=(int)$pdo->query("SELECT COUNT(*) FROM booking_attempts WHERE $where")->fetchColumn();}
  $threshold=settings($pdo)['cancel_review_threshold']??3;
  $stats['Repeated cancellations']=(int)$pdo->query("SELECT COUNT(*) FROM booking_attempts WHERE event_type='cancelled' AND created_at>=NOW()-INTERVAL 30 DAY")->fetchColumn();
  $flagged=$pdo->prepare("SELECT COUNT(*) FROM (SELECT user_id FROM booking_attempts WHERE created_at>=NOW()-INTERVAL 30 DAY AND event_type IN ('duplicate','conflict','rate_limited','cancel_attempt','cancelled') GROUP BY user_id HAVING SUM(event_type='cancelled')>=? OR SUM(event_type IN ('duplicate','conflict','rate_limited','cancel_attempt'))>=3) f");$flagged->execute([$threshold]);$stats['Flagged user accounts']=(int)$flagged->fetchColumn();
  $q=$pdo->prepare("SELECT a.*,u.name,u.email,r.truck_id,r.start_date,r.end_date,r.status reservation_status,(SELECT GROUP_CONCAT(DISTINCT u2.name ORDER BY u2.name SEPARATOR ', ') FROM booking_attempts a2 JOIN users u2 ON u2.id=a2.user_id WHERE a2.schedule_hash=a.schedule_hash AND a2.created_at>=NOW()-INTERVAL 30 DAY GROUP BY a2.schedule_hash HAVING COUNT(DISTINCT a2.user_id)>=2 LIMIT 1) matching_accounts FROM booking_attempts a JOIN users u ON u.id=a.user_id LEFT JOIN reservations r ON r.id=a.reservation_id WHERE (?='all' OR a.reviewed_at IS NULL) ORDER BY a.created_at DESC LIMIT 200");
  $q->execute([$action==='abuse_events'?'open':'all']);
  $events=$q->fetchAll();
  $repeated=$pdo->prepare("SELECT u.id,u.name,u.email,COUNT(*) cancellation_count,MAX(a.created_at) last_cancel FROM booking_attempts a JOIN users u ON u.id=a.user_id WHERE a.event_type='cancelled' AND a.created_at>=NOW()-INTERVAL 30 DAY GROUP BY u.id,u.name,u.email HAVING COUNT(*)>=? ORDER BY cancellation_count DESC");$repeated->execute([$threshold]);
  $restrictions=$pdo->query('SELECT b.user_id,b.restricted_until,b.reason,u.name,u.email FROM booking_restrictions b JOIN users u ON u.id=b.user_id WHERE b.restricted_until>NOW()')->fetchAll();
  $multi=$pdo->query("SELECT a.schedule_hash,COUNT(DISTINCT a.user_id) user_count,COUNT(*) attempts,MAX(a.created_at) last_seen,GROUP_CONCAT(DISTINCT u.name ORDER BY u.name SEPARATOR ', ') accounts FROM booking_attempts a JOIN users u ON u.id=a.user_id WHERE a.schedule_hash IS NOT NULL AND a.created_at>=NOW()-INTERVAL 30 DAY GROUP BY a.schedule_hash HAVING COUNT(DISTINCT a.user_id)>=2 ORDER BY last_seen DESC LIMIT 50")->fetchAll();
  $stats['Multi-account schedule signals']=count($multi);
  respond(['success'=>true,'stats'=>$stats,'events'=>$events,'repeated_cancellations'=>$repeated->fetchAll(),'restrictions'=>$restrictions,'multi_account_signals'=>$multi]);
}
if($action==='review_attempt'){
  if($role!=='admin') respond(['success'=>false,'message'=>'Admin access required.'],403);
  $q=$pdo->prepare('UPDATE booking_attempts SET reviewed_at=NOW(),reviewed_by=? WHERE id=? AND reviewed_at IS NULL');$q->execute([$user,(int)($_POST['id']??0)]);
  respond(['success'=>true,'message'=>'Activity marked as reviewed.']);
}
if($action==='restrict_user'){
  if($role!=='admin') respond(['success'=>false,'message'=>'Admin access required.'],403);
  $target=(int)($_POST['user_id']??0);$minutes=(int)($_POST['minutes']??15);$reason=trim($_POST['reason']??'Administrator review');
  if($target<1||$target===$user||$minutes<5||$minutes>1440) respond(['success'=>false,'message'=>'Choose a customer and a restriction between 5 minutes and 24 hours.'],422);
  $exists=$pdo->prepare("SELECT id FROM users WHERE id=? AND role='customer'");$exists->execute([$target]);if(!$exists->fetchColumn())respond(['success'=>false,'message'=>'Customer account was not found.'],404);
  $q=$pdo->prepare("INSERT INTO booking_restrictions(user_id,restricted_until,reason,updated_by) SELECT id,DATE_ADD(NOW(),INTERVAL ? MINUTE),?,? FROM users WHERE id=? AND role='customer' ON DUPLICATE KEY UPDATE restricted_until=VALUES(restricted_until),reason=VALUES(reason),updated_by=VALUES(updated_by)");$q->execute([$minutes,$reason,$user,$target]);
  respond(['success'=>true,'message'=>'Booking privileges temporarily restricted.']);
}
if($action==='restore_user'){
  if($role!=='admin') respond(['success'=>false,'message'=>'Admin access required.'],403);
  $q=$pdo->prepare('DELETE FROM booking_restrictions WHERE user_id=?');$q->execute([(int)($_POST['user_id']??0)]);
  respond(['success'=>true,'message'=>'Booking privileges restored.']);
}
if($action==='user_history'){
  if($role!=='admin') respond(['success'=>false,'message'=>'Admin access required.'],403);
  $q=$pdo->prepare('SELECT r.id,r.truck_id,t.truck_code,r.start_date,r.start_time,r.end_date,r.end_time,r.purpose,r.status,r.created_at FROM reservations r JOIN trucks t ON t.id=r.truck_id WHERE r.user_id=? ORDER BY r.created_at DESC LIMIT 100');$q->execute([(int)($_GET['user_id']??0)]);
  respond(['success'=>true,'reservations'=>$q->fetchAll()]);
}

if($action==='create'){
  if($role!=='customer') respond(['success'=>false,'message'=>'Customer access required.'],403);
  $key=trim($_POST['idempotency_key']??'');
  if(!preg_match('/^[a-f0-9-]{32,80}$/i',$key)){recordAttempt($pdo,$user,'invalid','Missing or malformed idempotency key',null,422,'Refresh the reservation form and try again.');respond(['success'=>false,'message'=>'Refresh the reservation form and try again.'],422);}
  $truck=(int)($_POST['truck_id']??0); $start=trim($_POST['start_date']??''); $end=trim($_POST['end_date']??'');$startTime=trim($_POST['start_time']??'');$endTime=trim($_POST['end_time']??'');
  $purpose=trim($_POST['purpose']??''); $pickup=trim($_POST['pickup_location']??''); $destination=trim($_POST['destination']??''); $contact=trim($_POST['contact_number']??''); $notes=trim($_POST['notes']??'');
  if($truck<1||!$purpose||!$pickup||!$destination||!$contact||!validDate($start)||!validDate($end)||!validTime($startTime)||!validTime($endTime)){recordAttempt($pdo,$user,'invalid','Missing required fields or malformed date/time',null,422,'Complete all required fields and enter valid dates and times.');respond(['success'=>false,'message'=>'Complete all required fields and enter valid dates and times.'],422);}
  if(!futureStart($start,$startTime)){recordAttempt($pdo,$user,'invalid','Reservation start is in the past',null,422,'Choose a reservation start date and time in the future.');respond(['success'=>false,'message'=>'Choose a reservation start date and time in the future.'],422);}
  if($start>$end||($start===$end&&$startTime>=$endTime)){recordAttempt($pdo,$user,'invalid','Reservation end is not after its start',null,422,'The end date and time must be after the start date and time.');respond(['success'=>false,'message'=>'The end date and time must be after the start date and time.'],422);}
  if(!preg_match('/^(09\d{9}|\+639\d{9}|639\d{9})$/',preg_replace('/[\s-]/','',$contact))){recordAttempt($pdo,$user,'invalid','Invalid contact number submitted',null,422,'Please enter a valid Philippine mobile number.');respond(['success'=>false,'message'=>'Please enter a valid Philippine mobile number.'],422);}
  $hash=hash('sha256',json_encode([$truck,$start,$startTime,$end,$endTime,$purpose,$pickup,$destination,$contact,$notes]));
  $scheduleHash=hash('sha256',json_encode([$truck,$start,$startTime,$end,$endTime]));
  try{
    $pdo->beginTransaction();
    // Lock the account first so simultaneous requests by the same user serialize.
    $lock=$pdo->prepare('SELECT id FROM users WHERE id=? FOR UPDATE');$lock->execute([$user]);
    $prior=$pdo->prepare('SELECT request_hash,event_type,reservation_id,http_status,response_message FROM booking_attempts WHERE user_id=? AND idempotency_key=?');$prior->execute([$user,$key]);$seen=$prior->fetch();
    if($seen){
      if(!hash_equals((string)$seen['request_hash'],$hash)){recordAttempt($pdo,$user,'invalid','Idempotency key reused with different booking details');$pdo->commit();respond(['success'=>false,'message'=>'This request key was already used. Refresh the form and try again.'],409);}
      $pdo->commit();
      respond(['success'=>$seen['event_type']==='created','id'=>$seen['reservation_id'],'message'=>$seen['response_message'],'replayed'=>true],(int)$seen['http_status']);
    }
    $cfg=settings($pdo);
    $restriction=$pdo->prepare('SELECT restricted_until FROM booking_restrictions WHERE user_id=? AND restricted_until>NOW()');$restriction->execute([$user]);
    if($until=$restriction->fetchColumn()){
      recordAttempt($pdo,$user,'rate_limited','Account temporarily restricted',null,429,'Booking is temporarily unavailable. Please try again later.',$key,$hash,$scheduleHash);$pdo->commit();respond(['success'=>false,'message'=>'Booking is temporarily unavailable. Please try again later.'],429);
    }
    $rate=$pdo->prepare("SELECT COUNT(*) FROM booking_attempts WHERE user_id=? AND created_at>=NOW()-INTERVAL ? MINUTE AND event_type IN ('created','duplicate','conflict','unavailable','rate_limited')");$rate->execute([$user,$cfg['rate_window_minutes']??10]);
    if((int)$rate->fetchColumn()>=(int)($cfg['rate_limit_attempts']??8)){
      $cooldown=$cfg['cooldown_minutes']??15;$up=$pdo->prepare('INSERT INTO booking_restrictions(user_id,restricted_until,reason) VALUES(?,DATE_ADD(NOW(),INTERVAL ? MINUTE),?) ON DUPLICATE KEY UPDATE restricted_until=VALUES(restricted_until),reason=VALUES(reason)');$up->execute([$user,$cooldown,'Automatic short booking cooldown after repeated attempts']);
      recordAttempt($pdo,$user,'rate_limited','Booking attempt rate exceeded',null,429,'Booking is temporarily unavailable. Please try again later.',$key,$hash,$scheduleHash);$pdo->commit();respond(['success'=>false,'message'=>'Booking is temporarily unavailable. Please try again later.'],429);
    }
    $q=$pdo->prepare('SELECT id,status FROM trucks WHERE id=? FOR UPDATE'); $q->execute([$truck]); $t=$q->fetch();
    if(!$t || $t['status']==='Maintenance') { $message=!$t?'Selected truck was not found.':'This truck is under maintenance.';recordAttempt($pdo,$user,'unavailable',$message,null,422,$message,$key,$hash,$scheduleHash);$pdo->commit();respond(['success'=>false,'message'=>$message],422); }
    $duplicate=$pdo->prepare("SELECT id FROM reservations WHERE user_id=? AND truck_id=? AND start_date=? AND start_time=? AND end_date=? AND end_time=? AND status IN ('Pending','Approved','Rented','Overdue') LIMIT 1");$duplicate->execute([$user,$truck,$start,$startTime,$end,$endTime]);
    if($duplicateId=$duplicate->fetchColumn()){$message='You already have a reservation for these dates. Please check your existing reservations.';recordAttempt($pdo,$user,'duplicate','Repeated active reservation request',(int)$duplicateId,409,$message,$key,$hash,$scheduleHash);$pdo->commit();respond(['success'=>false,'message'=>$message],409);}
    $own=$pdo->prepare("SELECT id FROM reservations WHERE user_id=? AND status IN ('Pending','Approved','Rented','Overdue') AND TIMESTAMP(start_date,start_time)<TIMESTAMP(?,?) AND TIMESTAMP(end_date,end_time)>TIMESTAMP(?,?) LIMIT 1");$own->execute([$user,$end,$endTime,$start,$startTime]);
    if($ownId=$own->fetchColumn()){$message='You already have a reservation that overlaps those dates. Please choose another date range.';recordAttempt($pdo,$user,'conflict','Overlapping reservation for same customer',(int)$ownId,409,$message,$key,$hash,$scheduleHash);$pdo->commit();respond(['success'=>false,'message'=>$message],409);}
    if(conflict($pdo,$truck,$start,$startTime,$end,$endTime)) {
      $next=$pdo->prepare("SELECT DATE_ADD(MAX(end_date),INTERVAL 1 DAY) FROM reservations WHERE truck_id=? AND status IN ('Pending','Approved','Rented','Overdue') AND start_date<=? AND end_date>=?");
      $next->execute([$truck,$end,$start]); $nextDate=$next->fetchColumn();
      $message='Your selected schedule is no longer available. Please choose another date or truck.';recordAttempt($pdo,$user,'conflict','Truck date range already reserved',null,409,$message,$key,$hash,$scheduleHash);$pdo->commit();respond(['success'=>false,'message'=>$message,'next_available_date'=>$nextDate],409);
    }
    $q=$pdo->prepare("INSERT INTO reservations(user_id,truck_id,start_date,start_time,end_date,end_time,purpose,pickup_location,destination,contact_number,notes,status) VALUES(?,?,?,?,?,?,?,?,?,?,?,'Pending')");
    $q->execute([$user,$truck,$start,$startTime,$end,$endTime,$purpose,$pickup,$destination,$contact,$notes]); $id=(int)$pdo->lastInsertId();
    recordAttempt($pdo,$user,'created',null,$id,200,'Reservation submitted successfully.',$key,$hash,$scheduleHash);
    notifyAdmins($pdo,'reservation_pending','New reservation request','A customer submitted a reservation request for truck '.$truck.'.',$id);
    $pdo->commit(); respond(['success'=>true,'id'=>$id]);
  }catch(Throwable $e){ if($pdo->inTransaction())$pdo->rollBack(); respond(['success'=>false,'message'=>'The reservation could not be saved. Please try again.'],500); }
}
if($action==='cancel_mine'){
  if($role!=='customer') respond(['success'=>false,'message'=>'Customer access required.'],403);
  $id=(int)($_POST['id']??0);
  try{$pdo->beginTransaction();$q=$pdo->prepare('SELECT * FROM reservations WHERE id=? FOR UPDATE');$q->execute([$id]);$r=$q->fetch();
    if(!$r|| (int)$r['user_id']!==$user){recordAttempt($pdo,$user,'cancel_attempt','Unauthorized or missing reservation cancellation',$r?(int)$r['id']:null,403,'Unable to cancel this reservation.');$pdo->commit();respond(['success'=>false,'message'=>'Unable to cancel this reservation.'],403);}
    if(!in_array($r['status'],['Pending','Approved'],true)){recordAttempt($pdo,$user,'cancel_attempt','Cancellation not allowed for current status',$id,409,'This reservation can no longer be cancelled.');$pdo->commit();respond(['success'=>false,'message'=>'This reservation can no longer be cancelled.'],409);}
    $pdo->prepare("UPDATE reservations SET status='Cancelled' WHERE id=?")->execute([$id]);recordAttempt($pdo,$user,'cancelled','Customer cancelled reservation',$id,200,'Reservation cancelled.');
    $cancelCfg=settings($pdo);$count=$pdo->prepare("SELECT COUNT(*) FROM booking_attempts WHERE user_id=? AND event_type='cancelled' AND created_at>=NOW()-INTERVAL 30 DAY");$count->execute([$user]);
    if((int)$count->fetchColumn()>=(int)($cancelCfg['cancel_review_threshold']??3)){recordAttempt($pdo,$user,'cancel_attempt','Repeated reservation cancellations flagged for administrator review',$id,200,'Repeated cancellations flagged for review.');}
    $pdo->commit();respond(['success'=>true,'message'=>'Reservation cancelled.']);
  }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();respond(['success'=>false,'message'=>'Unable to cancel this reservation.'],500);}
}
if($action==='mine'){
  if($role!=='customer') respond(['success'=>false,'message'=>'Customer access required.'],403);
  $q=$pdo->prepare('SELECT r.*,t.truck_code,t.plate_number FROM reservations r JOIN trucks t ON t.id=r.truck_id WHERE r.user_id=? ORDER BY r.created_at DESC'); $q->execute([$user]);
  respond(['success'=>true,'reservations'=>$q->fetchAll()]);
}
if($role!=='admin') respond(['success'=>false,'message'=>'Admin access required.'],403);
if($action==='all'){
  $q=$pdo->query('SELECT r.*,u.name customer,t.truck_code,t.plate_number FROM reservations r JOIN users u ON u.id=r.user_id JOIN trucks t ON t.id=r.truck_id ORDER BY r.created_at DESC');
  respond(['success'=>true,'reservations'=>$q->fetchAll()]);
}
if(in_array($action,['approve','reject','cancel','rent','return'],true)){
  $id=(int)($_POST['id']??0);
  if($id<1) respond(['success'=>false,'message'=>'Invalid reservation.'],422);
  try{
    $pdo->beginTransaction();
    $q=$pdo->prepare('SELECT r.*,t.status truck_status FROM reservations r JOIN trucks t ON t.id=r.truck_id WHERE r.id=? FOR UPDATE'); $q->execute([$id]); $r=$q->fetch();
    if(!$r){$pdo->rollBack();respond(['success'=>false,'message'=>'Reservation not found.'],404);}
    $event=$action; $title=''; $message='';
    if($action==='approve'){
      if($r['status']!=='Pending'){ $pdo->rollBack();respond(['success'=>false,'message'=>'Only pending reservations can be approved.'],409); }
      if($r['truck_status']==='Maintenance'||conflict($pdo,$r['truck_id'],$r['start_date'],$r['start_time'],$r['end_date'],$r['end_time'],$id)){ $pdo->rollBack();respond(['success'=>false,'message'=>'The truck is unavailable for those dates and times.'],409); }
      $pdo->prepare("UPDATE reservations SET status='Approved' WHERE id=?")->execute([$id]); $title='Booking confirmed'; $message='Your reservation for '.$r['start_date'].' '.$r['start_time'].' to '.$r['end_date'].' '.$r['end_time'].' was approved.';
    }elseif($action==='reject'||$action==='cancel'){
      if(!in_array($r['status'],['Pending','Approved'],true)){ $pdo->rollBack();respond(['success'=>false,'message'=>'This reservation cannot be changed.'],409); }
      $new=$action==='reject'?'Rejected':'Cancelled'; $pdo->prepare('UPDATE reservations SET status=? WHERE id=?')->execute([$new,$id]); $title='Reservation '.$new; $message='Your reservation was '.$new.'.';
    }elseif($action==='rent'){
      if($r['status']!=='Approved'){ $pdo->rollBack();respond(['success'=>false,'message'=>'Only approved reservations can be released as rentals.'],409); }
      $pdo->prepare("UPDATE reservations SET status='Rented' WHERE id=?")->execute([$id]);
      $pdo->prepare('INSERT INTO rental_transactions(reservation_id,checked_out_at) VALUES(?,NOW())')->execute([$id]);
      $title='Equipment released'; $message='Your reserved truck has been released for rental.';
    }else{
      if(!in_array($r['status'],['Rented','Overdue'],true)){ $pdo->rollBack();respond(['success'=>false,'message'=>'Only active rentals can be returned.'],409); }
      $condition=trim($_POST['condition']??''); if(!in_array($condition,['Good','Damaged','Needs maintenance'],true)){ $pdo->rollBack();respond(['success'=>false,'message'=>'Select a valid return condition.'],422); }
      $late=$pdo->query('SELECT CURDATE()')->fetchColumn()>$r['end_date'];
      $pdo->prepare("UPDATE reservations SET status='Returned',return_condition=?,returned_at=NOW() WHERE id=?")->execute([$condition,$id]);
      $pdo->prepare('UPDATE rental_transactions SET returned_at=NOW(),return_condition=?,is_late=? WHERE reservation_id=? AND returned_at IS NULL')->execute([$condition,(int)$late,$id]);
      if($condition==='Needs maintenance') $pdo->prepare("UPDATE trucks SET status='Maintenance' WHERE id=?")->execute([$r['truck_id']]);
      $title=$late?'Late return recorded':'Equipment returned'; $message=$late?'Your rental was returned after its due date.':'Your rental return was recorded.';
      if($late) notifyAdmins($pdo,'late_return','Late return','Reservation #'.$id.' was returned late.',$id);
    }
    notifyUser($pdo,(int)$r['user_id'],$event,$title,$message,$id);
    $pdo->commit(); respond(['success'=>true,'message'=>'Reservation updated successfully.']);
  }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();respond(['success'=>false,'message'=>'Unable to update this reservation. Run the rental tracking migration first.'],500);}
}
respond(['success'=>false,'message'=>'Unknown action.'],404);
