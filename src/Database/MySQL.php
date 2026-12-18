<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Database;

use Tak\Liveproto\Utils\Tools;

use Tak\Liveproto\Utils\Logging;

use Tak\Asyncio\Loop;

use Tak\Asyncio\Sync\Mutex;

use Tak\Asyncio\Database\Config;

use function Tak\Asyncio\Database\connect;

final class MySQL implements AbstractDB , AbstractPeers {
	protected object $connection;
	private array $columns = array();

	public function __construct(string $server,string $username,string $password,string $database){
		$url = parse_url('mysql://'.$server);
		$this->connection = connect(new Config(driver : 'mysql',host : trim($url['host'] ?? $server,chr(91).chr(93)),port : $url['port'] ?? null,username : $username,password : $password,database : $database,options : ['charset'=>'utf8mb4']));
	}
	public function init(string $table) : bool {
		if($this->connection->query('SHOW TABLES LIKE '.chr(39).$table.chr(39))->first() and $this->connection->query('SELECT * FROM '.$table.' LIMIT 1')->first()){
			return false;
		} else {
			$this->connection->query('CREATE TABLE IF NOT EXISTS '.$table.' (`id` BIGINT NOT NULL DEFAULT 0) DEFAULT CHARSET=utf8mb4');
			$this->connection->query('INSERT IGNORE INTO '.$table.' (`id`) VALUES (:id)',['id'=>0]);
			return true;
		}
	}
	public function set(string $table,string $key,mixed $value,string $type) : void {
		static $mutex = new Mutex;
		$lock = $mutex->acquire();
		try {
			if($this->exists($table,$key) === false){
				$this->connection->query('ALTER TABLE '.$table.' ADD COLUMN '.$this->missing().$key.chr(32).$type);
				unset($this->columns[$table]);
			}
			$this->connection->query('UPDATE '.$table.' SET '.$key.' = :new',['new'=>$value]);
		} catch(\Throwable $error){
			Logging::log('MySQL',$error->getMessage(),E_WARNING);
		} finally {
			Loop::queue($lock->release(...));
		}
	}
	public function get(string $table) : array | null {
		if($datas = $this->connection->query('SELECT * FROM '.$table.' LIMIT 1')->first()){
			return $this->castTypes($table,$datas);
		} else {
			return null;
		}
	}
	public function delete(string $table,string $key) : void {
		$this->connection->query('ALTER TABLE '.$table.' DROP COLUMN '.$key);
		unset($this->columns[$table]);
	}
	public function exists(string $table,string $key) : bool {
		return boolval(array_key_exists($key,$this->columns($table)));
	}
	private function columns(string $table) : array {
		if(isset($this->columns[$table]) === false){
			$this->columns[$table] = array_column($this->connection->query('SHOW COLUMNS FROM '.$table)->all(),'Type','Field');
		}
		return $this->columns[$table];
	}
	private function missing() : string {
		return $this->connection->isMariaDB() ? 'IF NOT EXISTS ' : strval(null);
	}
	public function initPeer(string $table) : bool {
		if($this->connection->query('SHOW TABLES LIKE '.chr(39).$table.chr(39))->first()){
			return false;
		} else {
			$this->connection->query('CREATE TABLE IF NOT EXISTS '.$table.' (`id` BIGINT PRIMARY KEY) DEFAULT CHARSET=utf8mb4');
			return true;
		}
	}
	public function setPeer(string $table,mixed $value) : void {
		static $mutex = new Mutex;
		$lock = $mutex->acquire();
		try {
			$keys = array_keys($value);
			foreach($value as $key => $val){
				if($this->exists($table,$key) === false){
					$type = Tools::inferType($val);
					$this->connection->query('ALTER TABLE '.$table.' ADD COLUMN '.$this->missing().'`'.$key.'` '.$type);
					unset($this->columns[$table]);
				}
			}
			$cols = implode(chr(96).chr(44).chr(96),$keys);
			$placeholders = chr(58).implode(chr(44).chr(58),$keys);
			$update = implode(chr(44),array_map(fn($k) => $k.' = VALUES('.$k.')',$keys));
			$this->connection->query('INSERT INTO '.$table.' (`'.$cols.'`) VALUES ('.$placeholders.') ON DUPLICATE KEY UPDATE '.$update,$value);
		} catch(\Throwable $error){
			Logging::log('MySQL',$error->getMessage(),E_WARNING);
		} finally {
			Loop::queue($lock->release(...));
		}
	}
	public function getPeer(string $table,string $key,mixed $value) : array | null {
		if($datas = $this->connection->query('SELECT * FROM '.$table.' WHERE '.$key.' = :value',['value'=>$value])->first()){
			return $this->castTypes($table,$datas);
		} else {
			return null;
		}
	}
	public function deletePeer(string $table,string $key,mixed $value) : void {
		$this->connection->query('DELETE FROM '.$table.' WHERE '.$key.' = :value',['value'=>$value]);
	}
	private function castTypes(string $table,array $datas) : array {
		foreach($this->columns($table) as $field => $type){
			if(array_key_exists($field,$datas)){
				$datas[$field] = Tools::specifyType(strval($type),$datas[$field]);
			}
		}
		return $datas;
	}
}

?>
