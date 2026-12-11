<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Network\Protocols;

use Tak\Liveproto\Network\TcpClient;

use Tak\Liveproto\Errors\TransportError;

use Tak\Liveproto\Utils\Helper;

final class TcpAbridged {
	public function __construct(? TcpClient $tcpClient = null){
		$tcpClient?->write(chr(239));
	}
	public function encode(string $body) : string {
		$length = strlen($body) >> 2;
		if($length < 0x7f):
			$message = chr($length);
		else:
			$message = chr(0x7f).substr(Helper::pack('V',$length),0,3);
		endif;
		return $message.$body;
	}
	public function decode(object $tcpClient) : string {
		$lengthByte = $tcpClient->read(1);
		empty($lengthByte) === false || throw new \RuntimeException('The connection with the server is not established !');
		$length = ord($lengthByte);
		if($length >= 0x7f):
			$lengthBytes = strval($tcpClient->read(3).chr(0));
			$length = Helper::unpack('V',$lengthBytes);
		endif;
		$length = $length << 2;
		$body = $tcpClient->read($length);
		empty($body) === false || throw new \RuntimeException('The connection with the server is not established !');
		if($length === 0x4):
			$code = Helper::unpack('l',$body);
			$code >= 0 || throw new TransportError(self::class,$code);
		endif;
		return $body;
	}
}

?>