<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Database;

use Tak\Liveproto\Utils\Tools;

use Tak\Liveproto\Utils\Logging;

use Tak\Asyncio\Loop;

use Tak\Asyncio\Sync\Mutex;

use PDO;

final class SQLite implements AbstractDB , AbstractPeers {
	protected object $connection;
	private array $columns = array();

	public function __construct(string $path){
		$this->connection = new PDO('sqlite:'.$path);
		$this->connection->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
		$this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
	}
	public function init(string $table) : bool {
		if($this->connection->query('SELECT name FROM sqlite_master WHERE type = \'table\' AND name = '.chr(39).$table.chr(39))->fetch()):
			return false;
		else:
			$this->connection->exec(
				'CREATE TABLE IF NOT EXISTS '.$table.' (
				`id` BIGINT NOT NULL DEFAULT 0
				)'
			);
			$this->connection->prepare('INSERT OR IGNORE INTO '.$table.' (`id`) VALUES (:id)')->execute(['id'=>0]);
			return true;
		endif;
	}
	public function set(string $table,string $key,mixed $value,string $type) : void {
		static $mutex = new Mutex;
		$lock = $mutex->acquire();
		try {
			if($this->exists($table,$key) === false):
				$this->connection->exec('ALTER TABLE '.$table.' ADD COLUMN '.$key.chr(32).$type);
				unset($this->columns[$table]);
			endif;
			$this->connection->prepare('UPDATE '.$table.' SET '.$key.' = :new')->execute(['new'=>$value]);
		} catch(\Throwable $error){
			Logging::log('SQLite',$error->getMessage(),E_WARNING);
		} finally {
			Loop::queue($lock->release(...));
		}
	}
	public function get(string $table) : array | null {
		$stmt = $this->connection->query('SELECT * FROM '.$table.' LIMIT 1');
		if($datas = $stmt->fetch()){
			return $this->castTypes($table,$datas);
		} else {
			return null;
		}
	}
	public function delete(string $table,string $key) : void {
		$this->connection->exec('UPDATE '.$table.' SET `'.$key.'` = NULL');
	}
	public function exists(string $table,string $key) : bool {
		return boolval(array_key_exists($key,$this->columns($table)));
	}
	private function columns(string $table) : array {
		if(isset($this->columns[$table]) === false):
			$stmt = $this->connection->query('PRAGMA table_info('.$table.')');
			$this->columns[$table] = array_column($stmt->fetchAll(),'type','name');
		endif;
		return $this->columns[$table];
	}
	public function initPeer(string $table) : bool {
		if($this->connection->query('SELECT name FROM sqlite_master WHERE type = \'table\' AND name = '.chr(39).$table.chr(39))->fetch()):
			return false;
		else:
			$this->connection->exec('CREATE TABLE IF NOT EXISTS '.$table.' (`id` BIGINT PRIMARY KEY)');
			return true;
		endif;
	}
	public function setPeer(string $table,mixed $value) : void {
		static $mutex = new Mutex;
		$lock = $mutex->acquire();
		try {
			$keys = array_keys($value);
			foreach($value as $key => $val):
				if($this->exists($table,$key) === false):
					$type = Tools::inferType($val);
					$this->connection->exec('ALTER TABLE '.$table.' ADD COLUMN `'.$key.'` '.$type);
					unset($this->columns[$table]);
				endif;
			endforeach;
			$this->connection->prepare(
				implode(chr(32),array(
					'INSERT INTO '.$table,
					'(`'.implode(chr(96).chr(44).chr(96),$keys).'`)',
					'VALUES',
					'('.chr(58).implode(chr(44).chr(58),$keys).')',
					'ON CONFLICT(`id`) DO UPDATE SET',
					implode(chr(44),array_map(fn(string $key) : string => strval($key.' = excluded.'.$key),$keys))
				))
			)->execute($value);
		} catch(\Throwable $error){
			Logging::log('SQLite',$error->getMessage(),E_WARNING);
		} finally {
			Loop::queue($lock->release(...));
		}
	}
	public function getPeer(string $table,string $key,mixed $value) : array | null {
		$stmt = $this->connection->prepare('SELECT * FROM '.$table.' WHERE '.$key.' = :value');
		$stmt->execute(['value'=>$value]);
		if($datas = $stmt->fetch()){
			return $this->castTypes($table,$datas);
		} else {
			return null;
		}
	}
	public function deletePeer(string $table,string $key,mixed $value) : void {
		$this->connection->prepare('DELETE FROM '.$table.' WHERE '.$key.' = :value')->execute(['value'=>$value]);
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