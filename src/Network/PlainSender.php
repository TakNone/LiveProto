<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Network;

use Tak\Liveproto\Errors\Security;

use Tak\Liveproto\Errors\NetworkError;

use Tak\Liveproto\Utils\Binary;

use Tak\Liveproto\Utils\Settings;

use Tak\Asyncio\Errors\TimeoutError;

final class PlainSender {
	public function __construct(protected object $transport,private readonly object $session){
	}
	public function send(object $request) : void {
		$writer = new Binary();
		$writer->writeLong(0);
		$writer->writeLong($this->session->getNewMsgId());
		$packet = $request->read();
		$writer->writeInt(strlen($packet));
		$writer->write($packet);
		$this->transport->send($writer->read());
	}
	public function receive() : object {
		try {
			$body = $this->transport->receive(floatval(Settings::envGuess('HANDSHAKE_TIMEOUT',15)));
		} catch(TimeoutError $error){
			throw new NetworkError('The server did not answer the handshake in time !',true,$error);
		}
		$reader = new Binary();
		$reader->write($body);
		$authKeyId = $reader->readLong();
		$authKeyId === 0 || throw new Security('The auth key id must be equal to zero !');
		$msgId = $reader->readLong();
		$messageLength = $reader->readInt();
		$message = $reader->read($messageLength);
		$reader = new Binary();
		$reader->write($message);
		return $reader->readObject();
	}
}

?>