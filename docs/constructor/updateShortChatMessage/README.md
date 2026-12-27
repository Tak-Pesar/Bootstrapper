[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / updateShortChatMessage

# updateShortChatMessage

Shortened constructor containing info on one new incoming text message from a chat

```tl
updateShortChatMessage#4d6deea5 flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true id:int from_id:long chat_id:long message:string pts:int pts_count:int date:int fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?long reply_to:flags.3?MessageReplyHeader entities:flags.7?Vector<MessageEntity> ttl_period:flags.25?int = Updates;
```

* ID : `#4d6deea5`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/updateShortChatMessage/](https://tl.liveproto.dev/constructor/updateShortChatMessage/)
* Telegram docs : [core.telegram.org/constructor/updateShortChatMessage](https://core.telegram.org/constructor/updateShortChatMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `out` | `true` | Flag `flags.1` | Whether the message is outgoing |
| `mentioned` | `true` | Flag `flags.4` | Whether we were mentioned in this message |
| `media_unread` | `true` | Flag `flags.5` | Whether the message contains some unread mentions |
| `silent` | `true` | Flag `flags.13` | If true, the message is a silent message, no notifications should be triggered |
| `id` | `int` | Required | ID of the message |
| `from_id` | `long` | Required | ID of the sender of the message |
| `chat_id` | `long` | Required | ID of the chat where the message was sent |
| `message` | `string` | Required | Message |
| `pts` | `int` | Required | PTS |
| `pts_count` | `int` | Required | PTS count |
| `date` | `int` | Required | date |
| `fwd_from` | [`MessageFwdHeader`](../../type/MessageFwdHeader/README.md) | Optional `flags.2` | Info about a forwarded message |
| `via_bot_id` | `long` | Optional `flags.11` | Info about the inline bot used to generate this message |
| `reply_to` | [`MessageReplyHeader`](../../type/MessageReplyHeader/README.md) | Optional `flags.3` | Reply (thread) information |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.7` | Entities for styled text |
| `ttl_period` | `int` | Optional `flags.25` | Time To Live of the message, once updateShortChatMessage.date+updateShortChatMessage.ttl\_period === time(), the message will be deleted on the server, and must be deleted locally as well |

## Type

[`Updates`](../../type/Updates/README.md)

Other constructors of this type : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Related

[`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md) , [`messageActionChatCreate`](../../constructor/messageActionChatCreate/README.md) , [`inputMessagesFilterChatPhotos`](../../constructor/inputMessagesFilterChatPhotos/README.md) , [`messageActionChatAddUser`](../../constructor/messageActionChatAddUser/README.md) , [`messageActionChatDeletePhoto`](../../constructor/messageActionChatDeletePhoto/README.md) , [`messageActionChatDeleteUser`](../../constructor/messageActionChatDeleteUser/README.md) , [`messageActionChatEditPhoto`](../../constructor/messageActionChatEditPhoto/README.md)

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
