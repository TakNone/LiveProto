<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Errors;

use Tak\Asyncio\Socket\ProxyError;

use RuntimeException;

use LogicException;

use Throwable;

final class NetworkError extends RuntimeException {
	public function __construct(string $message,public readonly bool $recoverable = true,? Throwable $previous = null){
		parent::__construct($message,0,$previous);
	}
	public function isRecoverable() : bool {
		return $this->recoverable;
	}
	static public function from(Throwable $error,? string $message = null) : self {
		if($error instanceof self):
			return $error;
		else:
			$permanent = boolval(($error instanceof ProxyError and $error->permanent) or $error instanceof LogicException);
			return new self(is_null($message) ? $error->getMessage() : $message.' : '.$error->getMessage(),$permanent === false,$error);
		endif;
	}
}

?>
