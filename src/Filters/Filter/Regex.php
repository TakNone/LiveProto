<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Filters\Filter;

use Tak\Liveproto\Filters\Filter;

use Tak\Liveproto\Utils\Instance;

final class Regex extends Filter {
	public function __construct(string ...$patterns){
		$this->items = $patterns;
	}
	public function apply(object $update) : array | false {
		$update->regex = new \stdClass;
		$update->regex->patterns = $this->items;
		if(Instance::is($update,'updateBotInlineSend')):
			if($update->regex->matched = $this->match($update->query)):
				return $update->regex->matched;
			endif;
		elseif(Instance::is($update,'updateBotInlineQuery')):
			if($update->regex->matched = $this->match($update->query)):
				return $update->regex->matched;
			endif;
		elseif(Instance::is($update,'updateBotCallbackQuery')):
			if($update->data and $update->regex->matched = $this->match($update->data)):
				return $update->regex->matched;
			endif;
		elseif(Instance::is($update,'updateInlineBotCallbackQuery')):
			if($update->data and $update->regex->matched = $this->match($update->data)):
				return $update->regex->matched;
			endif;
		elseif(Instance::is($update,'updateBusinessBotCallbackQuery')):
			if($update->data and $update->regex->matched = $this->match($update->data)):
				return $update->regex->matched;
			endif;
		elseif(Instance::is($update,'updateDraftMessage')):
			if($update->draft->message and $update->regex->matched = $this->match($update->draft->message)):
				return $update->regex->matched;
			endif;
		elseif(Instance::is($update,'updateStory')):
			if($update->story->caption and $update->regex->matched = $this->match($update->story->caption)):
				return $update->regex->matched;
			endif;
		elseif(Instance::is($update,'updateBotPrecheckoutQuery')):
			if($update->regex->matched = $this->match($update->payload)):
				return $update->regex->matched;
			endif;
		elseif(isset($update->message) and Instance::is($update->message,'message')):
			if($update->regex->matched = $this->match($update->message->message)):
				return $update->regex->matched;
			endif;
		endif;
		unset($update->regex->matched);
		return false;
	}
	private function match(string $subject) : array {
		$matched = array();
		foreach($this->items as $pattern):
			if(preg_match($pattern,$subject,$match)):
				$matched = array_merge($matched,$match);
			endif;
		endforeach;
		return $matched;
	}
}

?>