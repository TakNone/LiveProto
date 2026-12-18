<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Network;

use Tak\Liveproto\Errors\NetworkError;

use Tak\Liveproto\Enums\ProtocolType;

use Tak\Liveproto\Utils\Settings;

final class TcpTransport {
	public ? object $tcpClient = null;
	public private(set) object $protocol;
	private readonly ProtocolType $type;

	public function __construct(private readonly string $ip,private readonly int $port,private readonly int $dc_id,? ProtocolType $protocol = null,private readonly ? array $proxy = null,private readonly bool $test_mode = false,private readonly bool $media_only = false){
		if(is_null($proxy) === false and strtoupper($proxy['type']) === 'MTPROXY'):
			$this->type = ProtocolType::OBFUSCATED;
		else:
			$this->type = is_null($protocol) ? ProtocolType::FULL : $protocol;
		endif;
		$this->connect();
	}
	public function connect() : void {
		$this->close();
		$tcpClient = new TcpClient(floatval(Settings::envGuess('CONNECT_TIMEOUT',10)),intval(Settings::envGuess('READ_TIMEOUT',60)));
		$tcpClient->connect($this->ip,$this->port,$this->proxy);
		$class = strval('\\Tak\\Liveproto\\Network\\Protocols\\'.$this->type->value);
		$this->protocol = match($this->type){
			ProtocolType::ABRIDGED , ProtocolType::INTERMEDIATE , ProtocolType::PADDEDINTERMEDIATE => new $class(tcpClient : $tcpClient),
			ProtocolType::OBFUSCATED => new $class(tcpClient : $tcpClient,dc_id : $this->dc_id,test_mode : $this->test_mode,media_only : $this->media_only,secret : (is_null($this->proxy) ? null : $this->proxy['secret'])),
			ProtocolType::HTTP => new $class(host : $this->ip,port : $this->port),
			default => new $class
		};
		$this->tcpClient = $tcpClient;
	}
	public function send(string $packet) : void {
		$tcpClient = $this->tcpClient ?? throw new NetworkError('The connection was completely closed !');
		$tcpClient->write($this->protocol->encode($packet));
	}
	public function receive(float $idle = 0) : string {
		$tcpClient = $this->tcpClient ?? throw new NetworkError('The connection was completely closed !');
		if($idle > 0):
			$tcpClient->wait($idle);
		endif;
		return $this->protocol->decode($tcpClient);
	}
	public function close() : void {
		$tcpClient = $this->tcpClient;
		$this->tcpClient = null;
		$tcpClient?->close();
	}
	public function __destruct(){
		$this->close();
	}
}

?>
