[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / updateShortMessage

# updateShortMessage

Info about a message sent to (received from) another user

```tl
updateShortMessage#313bc7f8 flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true id:int user_id:long message:string pts:int pts_count:int date:int fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?long reply_to:flags.3?MessageReplyHeader entities:flags.7?Vector<MessageEntity> ttl_period:flags.25?int = Updates;
```

* ID : `#313bc7f8`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/updateShortMessage/](https://tl.liveproto.dev/constructor/updateShortMessage/)
* Telegram docs : [core.telegram.org/constructor/updateShortMessage](https://core.telegram.org/constructor/updateShortMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `out` | `true` | Flag `flags.1` | Whether the message is outgoing |
| `mentioned` | `true` | Flag `flags.4` | Whether we were mentioned in the message |
| `media_unread` | `true` | Flag `flags.5` | Whether there are some unread mentions in this message |
| `silent` | `true` | Flag `flags.13` | If true, the message is a silent message, no notifications should be triggered |
| `id` | `int` | Required | The message ID |
| `user_id` | `long` | Required | The ID of the sender (if outgoing will be the ID of the destination) of the message |
| `message` | `string` | Required | The message |
| `pts` | `int` | Required | PTS |
| `pts_count` | `int` | Required | PTS count |
| `date` | `int` | Required | date |
| `fwd_from` | [`MessageFwdHeader`](../../type/MessageFwdHeader/README.md) | Optional `flags.2` | Info about a forwarded message |
| `via_bot_id` | `long` | Optional `flags.11` | Info about the inline bot used to generate this message |
| `reply_to` | [`MessageReplyHeader`](../../type/MessageReplyHeader/README.md) | Optional `flags.3` | Reply and thread information |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.7` | Entities for styled text |
| `ttl_period` | `int` | Optional `flags.25` | Time To Live of the message, once message.date+message.ttl\_period === time(), the message will be deleted on the server, and must be deleted locally as well |

## Type

[`Updates`](../../type/Updates/README.md)

Other constructors of this type : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Related

[`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updateDeleteMessages`](../../constructor/updateDeleteMessages/README.md) , [`updateDraftMessage`](../../constructor/updateDraftMessage/README.md) , [`updateEditMessage`](../../constructor/updateEditMessage/README.md) , [`updateMessageID`](../../constructor/updateMessageID/README.md) , [`updateMessagePoll`](../../constructor/updateMessagePoll/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 124](../../layer/124/README.md) : Changed
* [Layer 119](../../layer/119/README.md) : Changed
* [Layer 53](../../layer/53/README.md) : Changed
* [Layer 48](../../layer/48/README.md) : Changed
* [Layer 45](../../layer/45/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Changed
* [Layer 34](../../layer/34/README.md) : Changed
* [Layer 25](../../layer/25/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
