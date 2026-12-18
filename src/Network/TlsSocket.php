<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Network;

use Tak\Liveproto\Utils\Helper;

use Tak\Asyncio\Socket\Connection;

final class TlsSocket {
	public const HEADER_LENGTH = 0x5;
	public const LIMIT_SIZE = 2 ** 14;

	private string $buffer;
	private bool $isFirst = true;

	public function __construct(private Connection $connection){
		$this->buffer = strval(null);
	}
	private function recordTls(? float $timeout = null) : void {
		do {
			$header = $this->connection->read(self::HEADER_LENGTH,$timeout);
			$size = Helper::unpack('n',substr($header,0x3,0x2));
			$read = $this->connection->read($size,$timeout);
		} while(ord($header[0]) !== 0x17);
		$this->buffer .= $read;
	}
	public function write(string $data,? float $timeout = null) : void {
		$message = strval(null);
		for($offset = 0; $offset < strlen($data); $offset += self::LIMIT_SIZE):
			$chunk = substr($data,$offset,self::LIMIT_SIZE);
			$message .= pack('C3',0x17,0x3,0x3).pack('n',strlen($chunk)).$chunk;
		endfor;
		if($this->isFirst):
			$message = pack('C6',0x14,0x3,0x3,0x0,0x1,0x1).$message;
			$this->isFirst = false;
		endif;
		$this->connection->write($message,$timeout);
	}
	public function read(int $length,? float $timeout = null) : string {
		while(strlen($this->buffer) < $length):
			$this->recordTls($timeout);
		endwhile;
		$content = substr($this->buffer,0,$length);
		$this->buffer = substr($this->buffer,$length);
		return $content;
	}
	public function peek(int $length,? float $timeout = null) : string {
		if(strlen($this->buffer) > 0):
			return substr($this->buffer,0,$length);
		else:
			return $this->connection->peek($length,$timeout);
		endif;
	}
	public function isClosed() : bool {
		return $this->connection->isClosed();
	}
	public function close() : void {
		$this->connection->close();
	}
}

?>
