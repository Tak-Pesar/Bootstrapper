[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageReplyHeader

# messageReplyHeader

Message replies and thread information

```tl
messageReplyHeader#ddb5ab75 flags:# reply_to_scheduled:flags.2?true forum_topic:flags.3?true quote:flags.9?true reply_to_ephemeral:flags.13?true reply_to_msg_id:flags.4?int reply_to_peer_id:flags.0?Peer reply_from:flags.5?MessageFwdHeader reply_media:flags.8?MessageMedia reply_to_top_id:flags.1?int quote_text:flags.6?string quote_entities:flags.7?Vector<MessageEntity> quote_offset:flags.10?int todo_item_id:flags.11?int poll_option:flags.12?bytes quote_rich:flags.14?Vector<RichText> = MessageReplyHeader;
```

* ID : `#ddb5ab75`
* Schema : API , Layer 233
* Added : [Layer 119](../../layer/119/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageReplyHeader/](https://tl.liveproto.dev/constructor/messageReplyHeader/)
* Telegram docs : [core.telegram.org/constructor/messageReplyHeader](https://core.telegram.org/constructor/messageReplyHeader)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `reply_to_scheduled` | `true` | Flag `flags.2` | This is a reply to a scheduled message |
| `forum_topic` | `true` | Flag `flags.3` | Whether this message was sent in a forum topic (except for the General topic) |
| `quote` | `true` | Flag `flags.9` | Whether this message is quoting a part of another message |
| `reply_to_ephemeral` | `true` | Flag `flags.13` |  |
| `reply_to_msg_id` | `int` | Optional `flags.4` | ID of message to which this message is replying |
| `reply_to_peer_id` | [`Peer`](../../type/Peer/README.md) | Optional `flags.0` | For replies sent in channel discussion threads of which the current user is not a member, the discussion group ID |
| `reply_from` | [`MessageFwdHeader`](../../type/MessageFwdHeader/README.md) | Optional `flags.5` | When replying to a message sent by a certain peer to another chat, contains info about the peer that originally sent the message to that other chat |
| `reply_media` | [`MessageMedia`](../../type/MessageMedia/README.md) | Optional `flags.8` | When replying to a media sent by a certain peer to another chat, contains the media of the replied-to message |
| `reply_to_top_id` | `int` | Optional `flags.1` | ID of the message that started this message thread |
| `quote_text` | `string` | Optional `flags.6` | Used to quote-reply to only a certain section (specified here) of the original message |
| `quote_entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.7` | Message entities for styled text from the quote\_text field |
| `quote_offset` | `int` | Optional `flags.10` | Offset of the message quote\_text within the original message (in UTF-16 code units) |
| `todo_item_id` | `int` | Optional `flags.11` | Can be set to reply to the specified item of a todo list |
| `poll_option` | `bytes` | Optional `flags.12` | If the message is a reply to a specific poll answer option , the option bytes of the answer the reply is directed at |
| `quote_rich` | `Vector<`[`RichText`](../../type/RichText/README.md)`>` | Optional `flags.14` |  |

## Type

[`MessageReplyHeader`](../../type/MessageReplyHeader/README.md)

Other constructors of this type : [`messageReplyStoryHeader`](../../constructor/messageReplyStoryHeader/README.md)

## Related

[`messageReplyStoryHeader`](../../constructor/messageReplyStoryHeader/README.md) , [`messageFwdHeader`](../../constructor/messageFwdHeader/README.md) , [`inputMessageReplyTo`](../../constructor/inputMessageReplyTo/README.md) , [`inputReplyToMessage`](../../constructor/inputReplyToMessage/README.md) , [`updateQuickReplyMessage`](../../constructor/updateQuickReplyMessage/README.md) , [`inputReplyToEphemeralMessage`](../../constructor/inputReplyToEphemeralMessage/README.md) , [`updateDeleteQuickReplyMessages`](../../constructor/updateDeleteQuickReplyMessages/README.md) , [`message`](../../constructor/message/README.md)

## Layer history

* [Layer 232](../../layer/232/README.md) : Changed
* [Layer 227](../../layer/227/README.md) : Changed
* [Layer 224](../../layer/224/README.md) : Changed
* [Layer 208](../../layer/208/README.md) : Changed
* [Layer 167](../../layer/167/README.md) : Changed
* [Layer 166](../../layer/166/README.md) : Changed
* [Layer 148](../../layer/148/README.md) : Changed
* [Layer 142](../../layer/142/README.md) : Changed
* [Layer 119](../../layer/119/README.md) : Added
