<?php
header('Content-Type: application/json'); session_start(); require_once __DIR__.'/../config/db.php';
$action=$_GET['action']??$_POST['action']??'list';
function validTruckDate($date){$d=DateTime::createFromFormat('!Y-m-d',$date);return $d&&$d->format('Y-m-d')===$date;}
function validTruckTime($time){return (bool)preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/',$time);}

if($action==='list'){
  $start=trim($_GET['start_date']??''); $end=trim($_GET['end_date']??'');$startTime=trim($_GET['start_time']??'00:00');$endTime=trim($_GET['end_time']??'23:59:59');
  $isAdmin=!empty($_SESSION['user_id']) && $_SESSION['role']==='admin';
  $params=[]; $where=$isAdmin?'1=1':"t.status <> 'Maintenance'";
  if(!$isAdmin && ($start!==''||$end!=='')){
    if(!validTruckDate($start)||!validTruckDate($end)||!validTruckTime($startTime)||!validTruckTime($endTime)||$start>$end||($start===$end&&$startTime>=$endTime)){http_response_code(422);exit(json_encode(['success'=>false,'message'=>'Enter a valid date and time range.']));}
    // A truck is available for the selected period when it has no Pending/Approved
    // active reservation overlapping that period. The overlap rule is inclusive.
    $where.=" AND NOT EXISTS (
      SELECT 1 FROM reservations r
      WHERE r.truck_id=t.id
        AND r.status IN ('Pending','Approved','Rented','Overdue')
        AND TIMESTAMP(r.start_date,r.start_time)<TIMESTAMP(?,?)
        AND TIMESTAMP(r.end_date,r.end_time)>TIMESTAMP(?,?)
    )";
    $params=[$end,$endTime,$start,$startTime];
  }
  $sql="SELECT t.*, CASE WHEN t.status='Maintenance' THEN 'Maintenance'
             WHEN EXISTS (SELECT 1 FROM reservations r WHERE r.truck_id=t.id AND r.status IN ('Pending','Approved','Rented','Overdue') AND TIMESTAMP(r.start_date,r.start_time)<=NOW() AND TIMESTAMP(r.end_date,r.end_time)>NOW()) THEN 'In Use'
             ELSE 'Available' END AS current_availability
        FROM trucks t WHERE $where ORDER BY t.id";
  $s=$pdo->prepare($sql); $s->execute($params);
  echo json_encode(['success'=>true,'trucks'=>$s->fetchAll(),'date_filtered'=>($start!==''&&$end!=='')]); exit;
}
if(empty($_SESSION['user_id']) || $_SESSION['role']!=='admin'){http_response_code(403);exit(json_encode(['success'=>false,'message'=>'Admin access required.']));}
if($action==='add'){
 $code=trim($_POST['truck_code']??''); $plate=trim($_POST['plate_number']??''); $type=trim($_POST['truck_type']??''); $capacity=(float)($_POST['capacity_tons']??0);
 if($code===''||$plate===''||$type===''||$capacity<=0){http_response_code(422);exit(json_encode(['success'=>false,'message'=>'Enter a truck code, plate, type, and positive capacity.']));}
 $s=$pdo->prepare("INSERT INTO trucks(truck_code,plate_number,truck_type,capacity_tons,status) VALUES(?,?,?,?, 'Available')");
 $s->execute([$code,$plate,$type,$capacity]);
 exit(json_encode(['success'=>true]));
}
if($action==='status'){
 $status=$_POST['status']??'';
 if(!in_array($status,['Available','Maintenance'],true)){
  http_response_code(422); exit(json_encode(['success'=>false,'message'=>'Choose Available or Maintenance.']));
 }
 $s=$pdo->prepare("UPDATE trucks SET status=? WHERE id=?");
 $s->execute([$status,(int)$_POST['id']]);
 exit(json_encode(['success'=>true,'message'=>'Truck status updated successfully.']));
}
exit(json_encode(['success'=>false,'message'=>'Unknown action.']));
