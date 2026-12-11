<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Network\Protocols;

use Tak\Liveproto\Errors\Security;

use Tak\Liveproto\Errors\TransportError;

use Tak\Liveproto\Utils\Helper;

use Tak\Liveproto\Utils\Binary;

final class TcpFull {
	private int $client_seqno = 0;
	private int $server_seqno = 0;

	public function encode(string $body) : string {
		$binary = new Binary();
		$binary->writeInt(strlen($body) + 12);
		$binary->writeInt($this->client_seqno);
		$this->client_seqno++;
		$binary->write($body);
		$message = $binary->read();
		$crc = crc32($message);
		$binary->write($message);
		$binary->writeInt($crc);
		return $binary->read();
	}
	public function decode(object $tcpClient) : string {
		$packetBytes = $tcpClient->read(4);
		empty($packetBytes) === false || throw new \RuntimeException('The connection with the server is not established !');
		$packet = Helper::unpack('l',$packetBytes);
		$packet >= 0 || throw new TransportError(self::class,$packet);
		$packet > 12 || throw new Security('The response is invalid !');
		$seqBytes = $tcpClient->read(4);
		empty($seqBytes) === false || throw new \RuntimeException('The connection with the server is not established !');
		$seq = Helper::unpack('V',$seqBytes);
		$seq === $this->server_seqno || throw new Security('The response is invalid !');
		$this->server_seqno++;
		$body = $tcpClient->read($packet - 12);
		empty($body) === false || throw new \RuntimeException('The connection with the server is not established !');
		$sum = $tcpClient->read(4);
		empty($sum) === false || throw new \RuntimeException('The connection with the server is not established !');
		$checksum = Helper::unpack('V',$sum);
		$validchecksum = crc32($packetBytes.$seqBytes.$body);
		$checksum === $validchecksum || throw new Security('The response is invalid !');
		return $body;
	}
}

?>