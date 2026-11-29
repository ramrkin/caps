<?php
header('Content-Type: application/json');
session_start();
require_once __DIR__.'/../config/db.php';

function respond($data, $code=200){ http_response_code($code); echo json_encode($data); exit; }
function validDate($date){
  $d=DateTime::createFromFormat('!Y-m-d',$date);
  return $d && $d->format('Y-m-d')===$date;
}
function conflict($pdo,$truck,$start,$end,$ignore=0){
  $q=$pdo->prepare("SELECT COUNT(*) FROM reservations WHERE truck_id=? AND id<>? AND status IN ('Pending','Approved','Rented','Overdue') AND start_date<=? AND end_date>=?");
  $q->execute([$truck,$ignore,$end,$start]); return (int)$q->fetchColumn()>0;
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
  $truck=(int)($_GET['truck_id']??0); $start=trim($_GET['start_date']??''); $end=trim($_GET['end_date']??'');
  if($truck<1||!validDate($start)||!validDate($end)||$start>$end) respond(['success'=>false,'message'=>'Enter a valid truck and date range.'],422);
  $q=$pdo->prepare('SELECT status FROM trucks WHERE id=?'); $q->execute([$truck]); $t=$q->fetch();
  respond(['success'=>true,'available'=>($t && $t['status']!=='Maintenance' && !conflict($pdo,$truck,$start,$end))]);
}
if(empty($_SESSION['user_id'])) respond(['success'=>false,'message'=>'Please log in.'],401);
$role=$_SESSION['role']??''; $user=(int)$_SESSION['user_id'];

if($action==='create'){
  if($role!=='customer') respond(['success'=>false,'message'=>'Customer access required.'],403);
  $truck=(int)($_POST['truck_id']??0); $start=trim($_POST['start_date']??''); $end=trim($_POST['end_date']??'');
  $purpose=trim($_POST['purpose']??''); $pickup=trim($_POST['pickup_location']??''); $destination=trim($_POST['destination']??''); $contact=trim($_POST['contact_number']??''); $notes=trim($_POST['notes']??'');
  if($truck<1||!$purpose||!$pickup||!$destination||!$contact||!validDate($start)||!validDate($end)) respond(['success'=>false,'message'=>'Complete all required fields and enter valid dates.'],422);
  if($start>$end) respond(['success'=>false,'message'=>'End Date must be on or after Start Date.'],422);
  if(!preg_match('/^(09\d{9}|\+639\d{9}|639\d{9})$/',preg_replace('/[\s-]/','',$contact))) respond(['success'=>false,'message'=>'Please enter a valid Philippine mobile number.'],422);
  try{
    $pdo->beginTransaction();
    $q=$pdo->prepare('SELECT id,status FROM trucks WHERE id=? FOR UPDATE'); $q->execute([$truck]); $t=$q->fetch();
    if(!$t || $t['status']==='Maintenance') { $pdo->rollBack(); respond(['success'=>false,'message'=>!$t?'Selected truck was not found.':'This truck is under maintenance.'],422); }
    if(conflict($pdo,$truck,$start,$end)) {
      $next=$pdo->prepare("SELECT DATE_ADD(MAX(end_date),INTERVAL 1 DAY) FROM reservations WHERE truck_id=? AND status IN ('Pending','Approved','Rented','Overdue') AND start_date<=? AND end_date>=?");
      $next->execute([$truck,$end,$start]); $nextDate=$next->fetchColumn();
      $pdo->rollBack(); respond(['success'=>false,'message'=>'Truck is already reserved for those dates. Please choose another date or truck.','next_available_date'=>$nextDate],409);
    }
    $q=$pdo->prepare("INSERT INTO reservations(user_id,truck_id,start_date,end_date,purpose,pickup_location,destination,contact_number,notes,status) VALUES(?,?,?,?,?,?,?,?,?,'Pending')");
    $q->execute([$user,$truck,$start,$end,$purpose,$pickup,$destination,$contact,$notes]); $id=(int)$pdo->lastInsertId();
    notifyAdmins($pdo,'reservation_pending','New reservation request','A customer submitted a reservation request for truck '.$truck.'.',$id);
    $pdo->commit(); respond(['success'=>true,'id'=>$id]);
  }catch(Throwable $e){ if($pdo->inTransaction())$pdo->rollBack(); respond(['success'=>false,'message'=>'The reservation could not be saved. Please try again.'],500); }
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
      if($r['truck_status']==='Maintenance'||conflict($pdo,$r['truck_id'],$r['start_date'],$r['end_date'],$id)){ $pdo->rollBack();respond(['success'=>false,'message'=>'The truck is unavailable for those dates.'],409); }
      $pdo->prepare("UPDATE reservations SET status='Approved' WHERE id=?")->execute([$id]); $title='Booking confirmed'; $message='Your reservation for '.$r['start_date'].' to '.$r['end_date'].' was approved.';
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
