<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Filters;

use Tak\Liveproto\Utils\Logging;

use Tak\Liveproto\Enums\PeerType;

use Tak\Liveproto\Utils\Instance;

final class Interfaces {
	public function __construct(private readonly string $name){
	}
	public function check(object $update) : bool {
		$client = $update->getClient();
		$isCustom = $update->is_custom;
		$update->is_custom = true;
		try {
			switch($this->name):
				case 'Tak\\Liveproto\\Filters\\Interfaces\\Outgoing':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->out) === true;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\Incoming':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->out) === false;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsMedia':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->media) === true;
					elseif(Instance::is($update,'updateServiceNotification')):
						return true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsNotMedia':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->media) === false;
					elseif(Instance::is($update,'updateServiceNotification')):
						return false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsReply':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->reply_to) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsNotReply':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->reply_to) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsViaBot':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->via_bot_id) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsNotViaBot':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->via_bot_id) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsEdited':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->edit_date) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsNotEdited':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->edit_date) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsHideEdited':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->edit_hide) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsNotHideEdited':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->edit_hide) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsQuickReply':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->quick_reply_shortcut_id) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsNotQuickReply':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->quick_reply_shortcut_id) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsMentioned':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->mentioned) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsNotMentioned':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->mentioned) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsSilent':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->silent) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsNotSilent':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->silent) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsPost':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->post) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsNotPost':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->post) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsSuggest':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->suggested_post) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsNotSuggest':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->suggested_post) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsPinned':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->pinned) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsNotPinned':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->pinned) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsForwarded':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->fwd_from) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsNotForwarded':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->fwd_from) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsBusiness':
					if(Instance::is($update->message,'message')):
						return isset($update->connection_id) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsNotBusiness':
					if(Instance::is($update->message,'message')):
						return isset($update->connection_id) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsPrivate':
					if(Instance::is($update->message,'message')):
						return boolval($client->get_peer_type($update->message->peer_id)->getChatType() === 'private');
					elseif(Instance::is($update,'updateBotCallbackQuery')):
						return boolval($client->get_peer_type($update->peer)->getChatType() === 'private');
					elseif(Instance::is($update,'updateBotInlineQuery')):
						return boolval(Instance::is($update->peer_type,'inlineQueryPeerTypePM')) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsNotPrivate':
					if(Instance::is($update->message,'message')):
						return boolval($client->get_peer_type($update->message->peer_id)->getChatType() !== 'private');
					elseif(Instance::is($update,'updateBotCallbackQuery')):
						return boolval($client->get_peer_type($update->peer)->getChatType() !== 'private');
					elseif(Instance::is($update,'updateBotInlineQuery')):
						return boolval(Instance::is($update->peer_type,'inlineQueryPeerTypePM')) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsGroup':
					if(Instance::is($update->message,'message')):
						return boolval($client->get_peer_type($update->message->peer_id)->getChatType() === 'group');
					elseif(Instance::is($update,'updateBotCallbackQuery')):
						return boolval($client->get_peer_type($update->peer)->getChatType() === 'group');
					elseif(Instance::is($update,'updateBotInlineQuery')):
						return boolval(Instance::is($update->peer_type,'inlineQueryPeerTypeChat')) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsNotGroup':
					if(Instance::is($update->message,'message')):
						return boolval($client->get_peer_type($update->message->peer_id)->getChatType() !== 'group');
					elseif(Instance::is($update,'updateBotCallbackQuery')):
						return boolval($client->get_peer_type($update->peer)->getChatType() !== 'group');
					elseif(Instance::is($update,'updateBotInlineQuery')):
						return boolval(Instance::is($update->peer_type,'inlineQueryPeerTypeChat')) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsSuperGroup':
					if(Instance::is($update->message,'message')):
						return boolval($client->get_peer_type($update->message->peer_id)->getChatType() === 'supergroup');
					elseif(Instance::is($update,'updateBotCallbackQuery')):
						return boolval($client->get_peer_type($update->peer)->getChatType() === 'supergroup');
					elseif(Instance::is($update,'updateBotInlineQuery')):
						return boolval(Instance::is($update->peer_type,'inlineQueryPeerTypeMegagroup')) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsNotSuperGroup':
					if(Instance::is($update->message,'message')):
						return boolval($client->get_peer_type($update->message->peer_id)->getChatType() !== 'supergroup');
					elseif(Instance::is($update,'updateBotCallbackQuery')):
						return boolval($client->get_peer_type($update->peer)->getChatType() !== 'supergroup');
					elseif(Instance::is($update,'updateBotInlineQuery')):
						return boolval(Instance::is($update->peer_type,'inlineQueryPeerTypeMegagroup')) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsChannel':
					if(Instance::is($update->message,'message')):
						return boolval($client->get_peer_type($update->message->peer_id)->getChatType() === 'channel');
					elseif(Instance::is($update,'updateBotCallbackQuery')):
						return boolval($client->get_peer_type($update->peer)->getChatType() === 'channel');
					elseif(Instance::is($update,'updateBotInlineQuery')):
						return boolval(Instance::is($update->peer_type,'inlineQueryPeerTypeBroadcast')) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsNotChannel':
					if(Instance::is($update->message,'message')):
						return boolval($client->get_peer_type($update->message->peer_id)->getChatType() !== 'channel');
					elseif(Instance::is($update,'updateBotCallbackQuery')):
						return boolval($client->get_peer_type($update->peer)->getChatType() !== 'channel');
					elseif(Instance::is($update,'updateBotInlineQuery')):
						return boolval(Instance::is($update->peer_type,'inlineQueryPeerTypeBroadcast')) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsBot':
					if(Instance::is($update->message,'message')):
						return boolval($client->get_peer_type($update->message->peer_id) === PeerType::BOT);
					elseif(Instance::is($update,'updateBotCallbackQuery')):
						return boolval($client->get_peer_type($update->peer) === PeerType::BOT);
					elseif(Instance::is($update,'updateBotInlineQuery')):
						return boolval(Instance::is($update->peer_type,'inlineQueryPeerTypeBotPM')) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsNotBot':
					if(Instance::is($update->message,'message')):
						return boolval($client->get_peer_type($update->message->peer_id) !== PeerType::BOT);
					elseif(Instance::is($update,'updateBotCallbackQuery')):
						return boolval($client->get_peer_type($update->peer) !== PeerType::BOT);
					elseif(Instance::is($update,'updateBotInlineQuery')):
						return boolval(Instance::is($update->peer_type,'inlineQueryPeerTypeBotPM')) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsSelf':
					if(Instance::is($update->message,'message')):
						return boolval($client->get_peer_type($update->message->peer_id) === PeerType::SELF);
					elseif(Instance::is($update,'updateBotCallbackQuery')):
						return boolval($client->get_peer_type($update->peer) === PeerType::SELF);
					elseif(Instance::is($update,'updateBotInlineQuery')):
						return boolval(Instance::is($update->peer_type,'inlineQueryPeerTypeSameBotPM')) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\IsNotSelf':
					if(Instance::is($update->message,'message')):
						return boolval($client->get_peer_type($update->message->peer_id) !== PeerType::SELF);
					elseif(Instance::is($update,'updateBotCallbackQuery')):
						return boolval($client->get_peer_type($update->peer) !== PeerType::SELF);
					elseif(Instance::is($update,'updateBotInlineQuery')):
						return boolval(Instance::is($update->peer_type,'inlineQueryPeerTypeSameBotPM')) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasEntity':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->entities) === true;
					elseif(Instance::is($update,'updateServiceNotification')):
						return empty($update->entities) === false;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasNotEntity':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->entities) === false;
					elseif(Instance::is($update,'updateServiceNotification')):
						return empty($update->entities) === true;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasReaction':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->reactions) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasNotReaction':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->reactions) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasReplyMarkup':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->reply_markup) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasNotReplyMarkup':
					if(Instance::is($update->message,'message')):
						return boolval($update->message->reply_markup) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasPhoto':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaPhoto')) === true;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaPhoto')) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasNotPhoto':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaPhoto')) === false;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaPhoto')) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasGeo':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaGeo')) === true;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaGeo')) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasNotGeo':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaGeo')) === false;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaGeo')) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasContact':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaContact')) === true;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaContact')) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasNotContact':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaContact')) === false;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaContact')) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasDocument':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaDocument')) === true;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaDocument')) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasNotDocument':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaDocument')) === false;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaDocument')) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasWebPage':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaWebPage')) === true;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaWebPage')) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasNotWebPage':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaWebPage')) === false;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaWebPage')) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasVenue':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaVenue')) === true;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaVenue')) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasNotVenue':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaVenue')) === false;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaVenue')) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasGame':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaGame')) === true;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaGame')) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasNotGame':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaGame')) === false;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaGame')) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasInvoice':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaInvoice')) === true;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaInvoice')) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasNotInvoice':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaInvoice')) === false;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaInvoice')) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasGeoLive':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaGeoLive')) === true;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaGeoLive')) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasNotGeoLive':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaGeoLive')) === false;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaGeoLive')) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasPoll':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaPoll')) === true;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaPoll')) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasNotPoll':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaPoll')) === false;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaPoll')) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasDice':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaDice')) === true;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaDice')) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasNotDice':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaDice')) === false;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaDice')) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasStory':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaStory')) === true;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaStory')) === true;
					else:
						return false;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\HasNotStory':
					if(Instance::is($update->message,'message')):
						return boolval(Instance::is($update->message->media,'messageMediaStory')) === false;
					elseif(Instance::is($update,'updateServiceNotification')):
						return boolval(Instance::is($update->media,'messageMediaStory')) === false;
					else:
						return true;
					endif;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\Message':
					return boolval(Instance::is($update->message,'message')) === true;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\NotMessage':
					return boolval(Instance::is($update->message,'message')) === false;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\Callback':
					return boolval(Instance::is($update,'updateBotCallbackQuery','updateInlineBotCallbackQuery','updateBusinessBotCallbackQuery')) === true;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\NotCallback':
					return boolval(Instance::is($update,'updateBotCallbackQuery','updateInlineBotCallbackQuery','updateBusinessBotCallbackQuery')) === false;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\Inline':
					return boolval(Instance::is($update,'updateBotInlineQuery','updateInlineBotCallbackQuery','updateBotInlineSend')) === true;
				case 'Tak\\Liveproto\\Filters\\Interfaces\\NotInline':
					return boolval(Instance::is($update,'updateBotInlineQuery','updateInlineBotCallbackQuery','updateBotInlineSend')) === false;
				default:
					$update->is_custom = $isCustom;
					return true;
			endswitch;
		} catch(\Throwable $error){
			Logging::log('Interfaces',$error->getMessage(),E_ERROR);
			$update->is_custom = $isCustom;
			return false;
		}
	}
}

?>