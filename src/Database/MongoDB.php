<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Database;

use Tak\Liveproto\Utils\Logging;

use Tak\Asyncio\Database\Config;

use function Tak\Asyncio\Database\connect;

final class MongoDB implements AbstractDB , AbstractPeers {
	protected object $connection;

	public function __construct(string $server,string $username,string $password,string $database){
		$url = parse_url('mongodb://'.$server);
		$this->connection = connect(new Config(driver : 'mongodb',host : trim($url['host'] ?? $server,chr(91).chr(93)),port : $url['port'] ?? null,username : empty($username) ? null : $username,password : empty($username) ? null : $password,database : $database));
	}
	public function init(string $table) : bool {
		if($this->connection->collection($table)->findOne(['_id'=>0])):
			return false;
		else:
			$this->connection->collection($table)->insertOne(['_id'=>0,'id'=>0]);
			return true;
		endif;
	}
	public function set(string $table,string $key,mixed $value,string $type) : void {
		try {
			$this->connection->collection($table)->updateOne(['_id'=>0],['$set'=>[$key=>$value]],['upsert'=>true]);
		} catch(\Throwable $error){
			Logging::log('MongoDB',$error->getMessage(),E_WARNING);
		}
	}
	public function get(string $table) : array | null {
		if($datas = $this->connection->collection($table)->findOne(['_id'=>0])):
			return array_diff_key($datas,['_id'=>null]);
		else:
			return null;
		endif;
	}
	public function delete(string $table,string $key) : void {
		$this->connection->collection($table)->updateOne(['_id'=>0],['$unset'=>[$key=>true]]);
	}
	public function exists(string $table,string $key) : bool {
		return boolval($this->connection->collection($table)->findOne(['_id'=>0,$key=>['$exists'=>true]]));
	}
	public function initPeer(string $table) : bool {
		return in_array($table,$this->connection->listCollections()) === false;
	}
	public function setPeer(string $table,mixed $value) : void {
		try {
			$this->connection->collection($table)->updateOne(['_id'=>$value['id']],['$set'=>$value],['upsert'=>true]);
		} catch(\Throwable $error){
			Logging::log('MongoDB',$error->getMessage(),E_WARNING);
		}
	}
	public function getPeer(string $table,string $key,mixed $value) : array | null {
		if($datas = $this->connection->collection($table)->findOne([$key === 'id' ? '_id' : $key=>$value])):
			return array_diff_key($datas,['_id'=>null]);
		else:
			return null;
		endif;
	}
	public function deletePeer(string $table,string $key,mixed $value) : void {
		$this->connection->collection($table)->deleteMany([$key === 'id' ? '_id' : $key=>$value]);
	}
}

?>
