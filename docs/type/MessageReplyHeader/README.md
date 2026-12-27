[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / MessageReplyHeader

# MessageReplyHeader

Reply information

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/MessageReplyHeader/](https://tl.liveproto.dev/type/MessageReplyHeader/)
* Telegram docs : [core.telegram.org/type/MessageReplyHeader](https://core.telegram.org/type/MessageReplyHeader)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messageReplyHeader`](../../constructor/messageReplyHeader/README.md) | `#ddb5ab75` | Message replies and thread information |
| [`messageReplyStoryHeader`](../../constructor/messageReplyStoryHeader/README.md) | `#0e5af939` | Represents a reply to a story |

## Signature

```tl
messageReplyHeader#ddb5ab75 flags:# reply_to_scheduled:flags.2?true forum_topic:flags.3?true quote:flags.9?true reply_to_ephemeral:flags.13?true reply_to_msg_id:flags.4?int reply_to_peer_id:flags.0?Peer reply_from:flags.5?MessageFwdHeader reply_media:flags.8?MessageMedia reply_to_top_id:flags.1?int quote_text:flags.6?string quote_entities:flags.7?Vector<MessageEntity> quote_offset:flags.10?int todo_item_id:flags.11?int poll_option:flags.12?bytes quote_rich:flags.14?Vector<RichText> = MessageReplyHeader;
messageReplyStoryHeader#e5af939 peer:Peer story_id:int = MessageReplyHeader;
```

## Used by

### Contained in 5

[`ephemeralMessage`](../../constructor/ephemeralMessage/README.md) , [`message`](../../constructor/message/README.md) , [`messageService`](../../constructor/messageService/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md)

## Layer history

* [Layer 119](../../layer/119/README.md) : Added
