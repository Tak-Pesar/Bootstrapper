[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / message

# message

A message

```tl
message#7600b9d3 flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true from_scheduled:flags.18?true legacy:flags.19?true edit_hide:flags.21?true pinned:flags.24?true noforwards:flags.26?true invert_media:flags.27?true flags2:# offline:flags2.1?true video_processing_pending:flags2.4?true paid_suggested_post_stars:flags2.8?true paid_suggested_post_ton:flags2.9?true id:int from_id:flags.8?Peer from_boosts_applied:flags.29?int from_rank:flags2.12?string peer_id:Peer saved_peer_id:flags.28?Peer fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?long via_business_bot_id:flags2.0?long guestchat_via_from:flags2.19?Peer reply_to:flags.3?MessageReplyHeader date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> views:flags.10?int forwards:flags.10?int replies:flags.23?MessageReplies edit_date:flags.15?int post_author:flags.16?string grouped_id:flags.17?long reactions:flags.20?MessageReactions restriction_reason:flags.22?Vector<RestrictionReason> ttl_period:flags.25?int quick_reply_shortcut_id:flags.30?int effect:flags2.2?long factcheck:flags2.3?FactCheck report_delivery_until_date:flags2.5?int paid_message_stars:flags2.6?long suggested_post:flags2.7?SuggestedPost schedule_repeat_period:flags2.10?int summary_from_language:flags2.11?string rich_message:flags2.13?RichMessage = Message;
```

* ID : `#7600b9d3`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/message/](https://tl.liveproto.dev/constructor/message/)
* Telegram docs : [core.telegram.org/constructor/message](https://core.telegram.org/constructor/message)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `out` | `true` | Flag `flags.1` | Is this an outgoing message |
| `mentioned` | `true` | Flag `flags.4` | Whether we were mentioned in this message |
| `media_unread` | `true` | Flag `flags.5` | Whether there are unread media attachments in this message, see here for more info on how to clear this flag |
| `silent` | `true` | Flag `flags.13` | Whether this is a silent message (no notification triggered) |
| `post` | `true` | Flag `flags.14` | Whether this is a channel post |
| `from_scheduled` | `true` | Flag `flags.18` | Whether this is a scheduled message |
| `legacy` | `true` | Flag `flags.19` | This is a legacy message: it has to be refetched with the new layer |
| `edit_hide` | `true` | Flag `flags.21` | Whether the message should be shown as not modified to the user, even if an edit date is present |
| `pinned` | `true` | Flag `flags.24` | Whether this message is pinned |
| `noforwards` | `true` | Flag `flags.26` | Whether this message is protected and thus cannot be forwarded; clients should also prevent users from saving attached media (i.e. videos should only be streamed, photos should be kept in RAM, et cetera) |
| `invert_media` | `true` | Flag `flags.27` | If set, any eventual webpage preview will be shown on top of the message instead of at the bottom |
| `flags2` | `#` | Bit field | Flags, see TL conditional fields |
| `offline` | `true` | Flag `flags2.1` | If set, the message was sent because of a scheduled action by the message sender, for example, as away, or a greeting service message |
| `video_processing_pending` | `true` | Flag `flags2.4` | The video contained in the message is currently being processed by the server (i.e. to generate alternative qualities, that will be contained in the final [messageMediaDocument](../../constructor/messageMediaDocument/README.md).alt\_document), and will be sent once the video is processed, which will happen approximately at the specified date (i.e. messages with this flag set should be treated similarly to scheduled messages, but instead of the scheduled date, date contains the estimated conversion date). See here for more info |
| `paid_suggested_post_stars` | `true` | Flag `flags2.8` | Set if this is a suggested channel post that was paid using Telegram Stars |
| `paid_suggested_post_ton` | `true` | Flag `flags2.9` | Set if this is a suggested channel post that was paid using Grams |
| `id` | `int` | Required | ID of the message |
| `from_id` | [`Peer`](../../type/Peer/README.md) | Optional `flags.8` | ID of the sender of the message |
| `from_boosts_applied` | `int` | Optional `flags.29` | Supergroups only, contains the number of boosts this user has given the current supergroup, and should be shown in the UI in the header of the message. Only present for incoming messages from non-anonymous supergroup members that have boosted the supergroup. Note that this counter should be locally overridden for non-anonymous outgoing messages, according to the current value of [channelFull](../../constructor/channelFull/README.md).boosts\_applied, to ensure the value is correct even for messages sent by the current user before a supergroup was boosted (or after a boost has expired or the number of boosts has changed); do not update this value for incoming messages from other users, even if their boosts have changed |
| `from_rank` | `string` | Optional `flags2.12` | Only in supergroups (never basic groups, where this information is contained elsewhere ), contains the sender's tag |
| `peer_id` | [`Peer`](../../type/Peer/README.md) | Required | Peer ID, the chat where this message was sent |
| `saved_peer_id` | [`Peer`](../../type/Peer/README.md) | Optional `flags.28` | Messages from a saved messages dialog will have peer=[inputPeerSelf](../../constructor/inputPeerSelf/README.md) and the saved\_peer\_id flag set to the ID of the saved dialog.Messages from a monoforum will have peer=ID of the monoforum and the saved\_peer\_id flag set to the ID of a topic |
| `fwd_from` | [`MessageFwdHeader`](../../type/MessageFwdHeader/README.md) | Optional `flags.2` | Info about forwarded messages |
| `via_bot_id` | `long` | Optional `flags.11` | ID of the inline bot that generated the message |
| `via_business_bot_id` | `long` | Optional `flags2.0` | Whether the message was sent by the business bot specified in via\_bot\_id on behalf of the user |
| `guestchat_via_from` | [`Peer`](../../type/Peer/README.md) | Optional `flags2.19` | If the message was posted by a guest bot , the peer on whose behalf the bot sent the message |
| `reply_to` | [`MessageReplyHeader`](../../type/MessageReplyHeader/README.md) | Optional `flags.3` | Reply information |
| `date` | `int` | Required | Date of the message |
| `message` | `string` | Required | The message |
| `media` | [`MessageMedia`](../../type/MessageMedia/README.md) | Optional `flags.9` | Media attachment |
| `reply_markup` | [`ReplyMarkup`](../../type/ReplyMarkup/README.md) | Optional `flags.6` | Reply markup (bot/inline keyboards) |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.7` | Message entities for styled text |
| `views` | `int` | Optional `flags.10` | View count for channel posts |
| `forwards` | `int` | Optional `flags.10` | Forward counter |
| `replies` | [`MessageReplies`](../../type/MessageReplies/README.md) | Optional `flags.23` | Info about post comments (for channels) or message replies (for groups) |
| `edit_date` | `int` | Optional `flags.15` | Last edit date of this message |
| `post_author` | `string` | Optional `flags.16` | Name of the author of this message for channel posts (with signatures enabled) |
| `grouped_id` | `long` | Optional `flags.17` | Multiple media messages sent using [messages.sendMultiMedia](../../method/messages.sendMultiMedia/README.md) with the same grouped ID indicate an album or media group |
| `reactions` | [`MessageReactions`](../../type/MessageReactions/README.md) | Optional `flags.20` | Reactions to this message |
| `restriction_reason` | `Vector<`[`RestrictionReason`](../../type/RestrictionReason/README.md)`>` | Optional `flags.22` | Contains the reason why access to this message must be restricted |
| `ttl_period` | `int` | Optional `flags.25` | Time To Live of the message, once message.date+message.ttl\_period === time(), the message will be deleted on the server, and must be deleted locally as well |
| `quick_reply_shortcut_id` | `int` | Optional `flags.30` | If set, this message is a quick reply shortcut message (note that quick reply shortcut messages sent to a private chat will not have this field set) |
| `effect` | `long` | Optional `flags2.2` | A message effect that should be played as specified here |
| `factcheck` | [`FactCheck`](../../type/FactCheck/README.md) | Optional `flags2.3` | Represents a fact-check |
| `report_delivery_until_date` | `int` | Optional `flags2.5` | Used for Telegram Gateway verification messages: if set and the current unixtime is bigger than the specified unixtime, invoke [messages.reportMessagesDelivery](../../method/messages.reportMessagesDelivery/README.md) passing the ID and the peer of this message as soon as it is received by the client (optionally batching requests for the same peer) |
| `paid_message_stars` | `long` | Optional `flags2.6` | The amount of stars the sender has paid to send the message, see here for more info |
| `suggested_post` | [`SuggestedPost`](../../type/SuggestedPost/README.md) | Optional `flags2.7` | Used to suggest a post to a channel, see here for more info on the full flow |
| `schedule_repeat_period` | `int` | Optional `flags2.10` | Once sent, this message will be automatically re-scheduled to be re-sent again this many seconds in the future, see here for more info on repeating scheduled messages |
| `summary_from_language` | `string` | Optional `flags2.11` | If set, clients should offer a summarization button for this message; contains the two-letter ISO 639-1 language code of the inferred language of the current message |
| `rich_message` | [`RichMessage`](../../type/RichMessage/README.md) | Optional `flags2.13` |  |

## Type

[`Message`](../../type/Message/README.md)

Other constructors of this type : [`messageEmpty`](../../constructor/messageEmpty/README.md) , [`messageService`](../../constructor/messageService/README.md)

## Related

[`draftMessage`](../../constructor/draftMessage/README.md) , [`encryptedMessage`](../../constructor/encryptedMessage/README.md) , [`ephemeralMessage`](../../constructor/ephemeralMessage/README.md) , [`messageEmpty`](../../constructor/messageEmpty/README.md) , [`messageRange`](../../constructor/messageRange/README.md) , [`messageReactions`](../../constructor/messageReactions/README.md) , [`messageReactor`](../../constructor/messageReactor/README.md) , [`messageReplies`](../../constructor/messageReplies/README.md)

## Layer history

* [Layer 227](../../layer/227/README.md) : Changed
* [Layer 225](../../layer/225/README.md) : Changed
* [Layer 223](../../layer/223/README.md) : Changed
* [Layer 221](../../layer/221/README.md) : Changed
* [Layer 217](../../layer/217/README.md) : Changed
* [Layer 206](../../layer/206/README.md) : Changed
* [Layer 200](../../layer/200/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 192](../../layer/192/README.md) : Changed
* [Layer 181](../../layer/181/README.md) : Changed
* [Layer 180](../../layer/180/README.md) : Changed
* [Layer 177](../../layer/177/README.md) : Changed
* [Layer 176](../../layer/176/README.md) : Changed
* [Layer 174](../../layer/174/README.md) : Changed
* [Layer 170](../../layer/170/README.md) : Changed
* [Layer 166](../../layer/166/README.md) : Changed
* [Layer 136](../../layer/136/README.md) : Changed
* [Layer 135](../../layer/135/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 124](../../layer/124/README.md) : Changed
* [Layer 120](../../layer/120/README.md) : Changed
* [Layer 119](../../layer/119/README.md) : Changed
* [Layer 105](../../layer/105/README.md) : Changed
* [Layer 102](../../layer/102/README.md) : Changed
* [Layer 101](../../layer/101/README.md) : Changed
* [Layer 100](../../layer/100/README.md) : Changed
* [Layer 87](../../layer/87/README.md) : Changed
* [Layer 73](../../layer/73/README.md) : Changed
* [Layer 70](../../layer/70/README.md) : Changed
* [Layer 53](../../layer/53/README.md) : Changed
* [Layer 48](../../layer/48/README.md) : Changed
* [Layer 45](../../layer/45/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Changed
* [Layer 36](../../layer/36/README.md) : Changed
* [Layer 34](../../layer/34/README.md) : Changed
* [Layer 31](../../layer/31/README.md) : Changed
* [Layer 25](../../layer/25/README.md) : Changed
* [Layer 18](../../layer/18/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
