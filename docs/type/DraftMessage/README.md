[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / DraftMessage

# DraftMessage

Represents a message draft

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/DraftMessage/](https://tl.liveproto.dev/type/DraftMessage/)
* Telegram docs : [core.telegram.org/type/DraftMessage](https://core.telegram.org/type/DraftMessage)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`draftMessageEmpty`](../../constructor/draftMessageEmpty/README.md) | `#1b0c841a` | Empty draft |
| [`draftMessage`](../../constructor/draftMessage/README.md) | `#60fe3294` | Represents a message draft |

## Signature

```tl
draftMessageEmpty#1b0c841a flags:# date:flags.0?int = DraftMessage;
draftMessage#60fe3294 flags:# no_webpage:flags.1?true invert_media:flags.6?true reply_to:flags.4?InputReplyTo message:string entities:flags.3?Vector<MessageEntity> media:flags.5?InputMedia date:int effect:flags.7?long suggested_post:flags.8?SuggestedPost rich_message:flags.9?RichMessage = DraftMessage;
```

## Used by

### Contained in 4

[`dialog`](../../constructor/dialog/README.md) , [`forumTopic`](../../constructor/forumTopic/README.md) , [`monoForumDialog`](../../constructor/monoForumDialog/README.md) , [`updateDraftMessage`](../../constructor/updateDraftMessage/README.md)

## Layer history

* [Layer 53](../../layer/53/README.md) : Added
