<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Filters\Filter;

use Tak\Liveproto\Filters\Filter;

use Tak\Liveproto\Utils\Instance;

final class Chats extends Filter {
	public function __construct(int ...$ids){
		$this->items = array_filter($ids);
	}
	public function apply(object $update) : bool {
		if(Instance::is($update,'updateBotInlineSend')):
			return in_array($update->user_id,$this->items);
		elseif(Instance::is($update,'updateBotInlineQuery')):
			return in_array($update->user_id,$this->items);
		elseif(Instance::is($update,'updateBotCallbackQuery')):
			return in_array($this->getId($update->peer),$this->items) || in_array($update->user_id,$this->items);
		elseif(Instance::is($update,'updateInlineBotCallbackQuery')):
			return in_array($update->user_id,$this->items);
		elseif(Instance::is($update,'updateBusinessBotCallbackQuery')):
			return in_array($this->getId($update->message->peer_id),$this->items) || in_array($update->user_id,$this->items);
		elseif(Instance::is($update,'updateDraftMessage')):
			return in_array($this->getId($update->peer),$this->items);
		elseif(Instance::is($update,'updateStory')):
			return in_array($this->getId($update->peer),$this->items);
		elseif(Instance::is($update,'updateBotPrecheckoutQuery')):
			return in_array($update->user_id,$this->items);
		elseif(isset($update->message) and Instance::is($update->message,'message')):
			return in_array($this->getId($update->message->peer_id),$this->items) || boolval(is_null($update->message->from_id) === false and in_array($this->getId($update->message->from_id),$this->items));
		endif;
		return false;
	}
	private function getId(object $peer) : int {
		return match(true){
			isset($peer->user_id) and is_int($peer->user_id) => $peer->user_id,
			isset($peer->chat_id) and is_int($peer->chat_id) => $peer->chat_id,
			isset($peer->channel_id) and is_int($peer->channel_id) => $peer->channel_id,
			default => 0
		};
	}
}

?>