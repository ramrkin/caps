<?php
header('Content-Type: application/json'); session_start();
require_once __DIR__.'/../config/db.php';
$action=$_POST['action']??$_GET['action']??'';

if($action==='session'){
  if(empty($_SESSION['user_id'])){
    http_response_code(401);
    exit(json_encode(['success'=>false,'message'=>'Please log in.']));
  }
  $stmt=$pdo->prepare('SELECT id,name,email,role FROM users WHERE id=? LIMIT 1');
  $stmt->execute([$_SESSION['user_id']]);
  $u=$stmt->fetch();
  if(!$u || !in_array($u['role'],['admin','customer'],true)){
    $_SESSION=[];
    session_destroy();
    http_response_code(401);
    exit(json_encode(['success'=>false,'message'=>'Please log in.']));
  }
  $_SESSION['role']=$u['role'];
  $_SESSION['name']=$u['name'];
  if(empty($_SESSION['csrf_token'])) $_SESSION['csrf_token']=bin2hex(random_bytes(32));
  exit(json_encode(['success'=>true,'csrf_token'=>$_SESSION['csrf_token'],'user'=>['id'=>$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role']]]));
}

if($action==='register'){
  $name=trim($_POST['name']??'');
  $email=trim($_POST['email']??'');
  $password=$_POST['password']??'';
  if($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<6){
    http_response_code(422);
    exit(json_encode(['success'=>false,'message'=>'Enter a valid name, email, and password of at least 6 characters.']));
  }
  $q=$pdo->prepare("SELECT id FROM users WHERE email=? LIMIT 1"); $q->execute([$email]);
  if($q->fetch()) exit(json_encode(['success'=>false,'message'=>'That email is already registered.']));
  $stmt=$pdo->prepare("INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,'customer')");
  $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
  exit(json_encode(['success'=>true,'message'=>'Account created successfully.']));
}

if($action==='login'){
  $email=trim($_POST['email']??''); $password=$_POST['password']??'';
  if(!filter_var($email,FILTER_VALIDATE_EMAIL)||$password===''){http_response_code(422);exit(json_encode(['success'=>false,'message'=>'Enter a valid email and password.']));}
  $stmt=$pdo->prepare("SELECT id,name,email,password_hash,role FROM users WHERE email=? LIMIT 1");
  $stmt->execute([$email]); $u=$stmt->fetch();
  if(!$u || !password_verify($password,$u['password_hash'])){
    http_response_code(401); exit(json_encode(['success'=>false,'message'=>'Invalid email or password.']));
  }
  session_regenerate_id(true); $_SESSION['user_id']=$u['id']; $_SESSION['role']=$u['role']; $_SESSION['name']=$u['name']; $_SESSION['csrf_token']=bin2hex(random_bytes(32));
  exit(json_encode(['success'=>true,'csrf_token'=>$_SESSION['csrf_token'],'user'=>['id'=>$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role']]]));
}
if($action==='logout'){session_destroy();exit(json_encode(['success'=>true]));}
exit(json_encode(['success'=>false,'message'=>'Unknown action.']));
