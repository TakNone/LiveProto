<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Utils;

use Tak\Liveproto\Tl\Schema;

abstract class Memory {
	static private array $limits = array();
	static private int $baseline = 0;
	static private int $slack = 0;
	static private int $collected = 0;
	static private int $released = 0;
	static private int $swept = 0;

	static public function cleanup(bool $force = false) : int {
		if(empty(self::$limits)):
			self::$limits = array(
				'growth'=>intval(Settings::envGuess('GC_GROWTH',0x800000)),
				'slack'=>intval(Settings::envGuess('GC_SLACK',0x1000000)),
				'interval'=>intval(Settings::envGuess('GC_INTERVAL',60)),
				'sweep'=>intval(Settings::envGuess('GC_SWEEP',300))
			);
			self::$collected = time();
			self::$swept = time();
		endif;
		$time = time();
		$usage = memory_get_usage();
		self::$baseline = min(self::$baseline,$usage);
		if($force or $time - self::$swept >= self::$limits['sweep']):
			self::$swept = $time;
			Schema::sweep();
		endif;
		if($force or $time - self::$collected >= self::$limits['interval'] or $usage - self::$baseline >= max(self::$limits['growth'],self::$baseline >> 5)):
			self::$collected = $time;
			gc_collect_cycles();
			self::$baseline = memory_get_usage();
		endif;
		$slack = memory_get_usage(true) - memory_get_usage();
		self::$slack = min(self::$slack,$slack);
		if($slack - self::$slack >= self::$limits['slack'] and ($force or $time > self::$released)):
			self::$released = $time;
			gc_mem_caches();
			self::$slack = memory_get_usage(true) - memory_get_usage();
		endif;
		return $usage - memory_get_usage();
	}
}

?>