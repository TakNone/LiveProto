<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Database;

use Tak\Liveproto\Utils\Tools;

use Tak\Liveproto\Utils\Logging;

use Tak\Asyncio\Loop;

use Tak\Asyncio\Sync\Mutex;

use Tak\Asyncio\Database\Config;

use function Tak\Asyncio\Database\connect;

final class PostgreSQL implements AbstractDB , AbstractPeers {
	protected object $connection;
	private array $columns = array();

	public function __construct(string $server,string $username,string $password,string $database){
		$url = parse_url('postgresql://'.$server);
		$this->connection = connect(new Config(driver : 'postgresql',host : trim($url['host'] ?? $server,chr(91).chr(93)),port : $url['port'] ?? null,username : $username,password : $password,database : $database));
	}
	public function init(string $table) : bool {
		if($this->tables($table) and $this->connection->query('SELECT * FROM "'.$table.'" LIMIT 1')->first()):
			return false;
		else:
			$this->connection->query('CREATE TABLE IF NOT EXISTS "'.$table.'" ("id" BIGINT NOT NULL DEFAULT 0)');
			$this->connection->query('INSERT INTO "'.$table.'" ("id") VALUES (:id)',['id'=>0]);
			return true;
		endif;
	}
	public function set(string $table,string $key,mixed $value,string $type) : void {
		static $mutex = new Mutex;
		$lock = $mutex->acquire();
		try {
			if($this->exists($table,$key) === false):
				$this->connection->query('ALTER TABLE "'.$table.'" ADD COLUMN IF NOT EXISTS "'.$key.'" '.$this->type($type));
				unset($this->columns[$table]);
			endif;
			$this->connection->query('UPDATE "'.$table.'" SET "'.$key.'" = :new',['new'=>$value]);
		} catch(\Throwable $error){
			Logging::log('PostgreSQL',$error->getMessage(),E_WARNING);
		} finally {
			Loop::queue($lock->release(...));
		}
	}
	public function get(string $table) : array | null {
		if($datas = $this->connection->query('SELECT * FROM "'.$table.'" LIMIT 1')->first()):
			return $this->castTypes($table,$datas);
		else:
			return null;
		endif;
	}
	public function delete(string $table,string $key) : void {
		$this->connection->query('ALTER TABLE "'.$table.'" DROP COLUMN "'.$key.'"');
		unset($this->columns[$table]);
	}
	public function exists(string $table,string $key) : bool {
		return boolval(array_key_exists($key,$this->columns($table)));
	}
	private function tables(string $table) : bool {
		return boolval($this->connection->query('SELECT tablename FROM pg_tables WHERE schemaname = current_schema() AND tablename = :name',['name'=>$table])->first());
	}
	private function columns(string $table) : array {
		if(isset($this->columns[$table]) === false):
			$this->columns[$table] = array_column($this->connection->query('SELECT column_name , data_type FROM information_schema.columns WHERE table_schema = current_schema() AND table_name = :name',['name'=>$table])->all(),'data_type','column_name');
		endif;
		return $this->columns[$table];
	}
	private function type(string $type) : string {
		return match(true){
			str_starts_with($type,'LONGTEXT') => 'TEXT',
			str_starts_with($type,'REAL') => 'DOUBLE PRECISION',
			default => $type
		};
	}
	public function initPeer(string $table) : bool {
		if($this->tables($table)):
			return false;
		else:
			$this->connection->query('CREATE TABLE IF NOT EXISTS "'.$table.'" ("id" BIGINT PRIMARY KEY)');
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
					$this->connection->query('ALTER TABLE "'.$table.'" ADD COLUMN IF NOT EXISTS "'.$key.'" '.$this->type($type));
					unset($this->columns[$table]);
				endif;
			endforeach;
			$this->connection->query(
				implode(chr(32),array(
					'INSERT INTO "'.$table.'"',
					'("'.implode(chr(34).chr(44).chr(34),$keys).'")',
					'VALUES',
					'('.chr(58).implode(chr(44).chr(58),$keys).')',
					'ON CONFLICT("id") DO UPDATE SET',
					implode(chr(44),array_map(fn(string $key) : string => strval('"'.$key.'" = excluded."'.$key.'"'),$keys))
				)),
				$value
			);
		} catch(\Throwable $error){
			Logging::log('PostgreSQL',$error->getMessage(),E_WARNING);
		} finally {
			Loop::queue($lock->release(...));
		}
	}
	public function getPeer(string $table,string $key,mixed $value) : array | null {
		if($datas = $this->connection->query('SELECT * FROM "'.$table.'" WHERE "'.$key.'" = :value',['value'=>$value])->first()):
			return $this->castTypes($table,$datas);
		else:
			return null;
		endif;
	}
	public function deletePeer(string $table,string $key,mixed $value) : void {
		$this->connection->query('DELETE FROM "'.$table.'" WHERE "'.$key.'" = :value',['value'=>$value]);
	}
	private function castTypes(string $table,array $datas) : array {
		foreach($this->columns($table) as $field => $type):
			if(array_key_exists($field,$datas)):
				$datas[$field] = Tools::specifyType(strval($type),$datas[$field]);
			endif;
		endforeach;
		return $datas;
	}
}

?>
