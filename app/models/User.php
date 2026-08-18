<?php
declare(strict_types=1); namespace App\Models; use App\Core\Model;
final class User extends Model {
 public function find(int $id): ?array {$s=$this->db->prepare('SELECT * FROM users WHERE id=?');$s->execute([$id]);return $s->fetch()?:null;}
 public function authenticate(string $email,string $password): ?array {$s=$this->db->prepare("SELECT * FROM users WHERE email=? AND status='active'");$s->execute([$email]);$u=$s->fetch();return $u&&password_verify($password,$u['password'])?$u:null;}
 public function paginated(string $term,string $role,string $status,int $page): array {$w=[];$p=[];if($term!==''){$w[]='(name LIKE ? OR email LIKE ? OR phone LIKE ?)';$p=array_merge($p,["%$term%","%$term%","%$term%"]);}if($role!==''){$w[]='role=?';$p[]=$role;}if($status!==''){$w[]='status=?';$p[]=$status;}$where=$w?'WHERE '.implode(' AND ',$w):'';$s=$this->db->prepare("SELECT COUNT(*) FROM users $where");$s->execute($p);$total=(int)$s->fetchColumn();$s=$this->db->prepare("SELECT id,name,email,phone,role,status,created_at FROM users $where ORDER BY id DESC LIMIT 10 OFFSET ".(($page-1)*10));$s->execute($p);return [$s->fetchAll(),$total];}
 public function save(array $d,?int $id=null): void {if($id){$q='UPDATE users SET name=?,email=?,phone=?,role=?,status=?'.($d['password']?',password=?':'').' WHERE id=?';$v=[$d['name'],$d['email'],$d['phone'],$d['role'],$d['status']];if($d['password'])$v[]=password_hash($d['password'],PASSWORD_DEFAULT);$v[]=$id;}else{$q='INSERT INTO users(name,email,phone,password,role,status) VALUES(?,?,?,?,?,?)';$v=[$d['name'],$d['email'],$d['phone'],password_hash($d['password'],PASSWORD_DEFAULT),$d['role'],$d['status']];}$this->db->prepare($q)->execute($v);}
 public function delete(int $id):void{$this->db->prepare('DELETE FROM users WHERE id=?')->execute([$id]);}
 public function admins():array{return $this->db->query("SELECT id FROM users WHERE role='admin' AND status='active'")->fetchAll();}
}
