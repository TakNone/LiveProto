<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Database;

use Tak\Liveproto\Utils\Logging;

use Tak\Asyncio\Loop;

use Tak\Asyncio\Sync\Mutex;

use Tak\Asyncio\Database\Config;

use function Tak\Asyncio\Database\connect;

final class Redis implements AbstractDB , AbstractPeers {
	protected object $connection;

	public function __construct(string $server,string $username,string $password,string $database){
		$url = parse_url('redis://'.$server);
		$this->connection = connect(new Config(driver : 'redis',host : trim($url['host'] ?? $server,chr(91).chr(93)),port : $url['port'] ?? null,username : empty($username) ? null : $username,password : empty($password) ? null : $password,database : strval(intval($database))));
	}
	public function init(string $table) : bool {
		if($this->connection->exists($table)):
			return false;
		else:
			$this->connection->hsetnx($table,'id',$this->encode(0));
			return true;
		endif;
	}
	public function set(string $table,string $key,mixed $value,string $type) : void {
		try {
			$this->connection->hset($table,$key,$this->encode($value));
		} catch(\Throwable $error){
			Logging::log('Redis',$error->getMessage(),E_WARNING);
		}
	}
	public function get(string $table) : array | null {
		if($datas = $this->connection->hgetall($table)):
			return array_map($this->decode(...),$datas);
		else:
			return null;
		endif;
	}
	public function delete(string $table,string $key) : void {
		$this->connection->hdel($table,$key);
	}
	public function exists(string $table,string $key) : bool {
		return boolval($this->connection->hexists($table,$key));
	}
	private function encode(mixed $value) : string {
		return json_encode($value,JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
	}
	private function decode(string $value) : mixed {
		return json_decode($value,true,flags : JSON_THROW_ON_ERROR);
	}
	private function indexes(array $value) : array {
		return array_filter($value,fn(mixed $val,string $key) : bool => $key !== 'id' and (is_int($val) or (is_string($val) and str_starts_with($val,'serialize:') === false)),ARRAY_FILTER_USE_BOTH);
	}
	public function initPeer(string $table) : bool {
		return boolval($this->connection->exists($table)) === false;
	}
	public function setPeer(string $table,mixed $value) : void {
		static $mutex = new Mutex;
		$lock = $mutex->acquire();
		try {
			$id = strval($value['id']);
			if($datas = $this->connection->hget($table,$id)):
				$value += $this->decode($datas);
			endif;
			$commands = array(['HSET',$table,$id,$this->encode($value)]);
			foreach($this->indexes($value) as $key => $val):
				$commands []= ['HSET',$table.chr(58).$key,strval($val),$id];
			endforeach;
			$this->connection->multi($commands);
		} catch(\Throwable $error){
			Logging::log('Redis',$error->getMessage(),E_WARNING);
		} finally {
			Loop::queue($lock->release(...));
		}
	}
	public function getPeer(string $table,string $key,mixed $value) : array | null {
		$id = $key === 'id' ? $value : $this->connection->hget($table.chr(58).$key,strval($value));
		if(is_null($id) === false and $datas = $this->connection->hget($table,strval($id))):
			$datas = $this->decode($datas);
			return (array_key_exists($key,$datas) and $datas[$key] === $value) ? $datas : null;
		else:
			return null;
		endif;
	}
	public function deletePeer(string $table,string $key,mixed $value) : void {
		if($datas = $this->getPeer($table,$key,$value)):
			$this->connection->hdel($table,strval($datas['id']));
		endif;
	}
}

?>
