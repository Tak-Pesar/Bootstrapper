[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / SuggestedPost

# SuggestedPost

Contains info about a suggested post

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/SuggestedPost/](https://tl.liveproto.dev/type/SuggestedPost/)
* Telegram docs : [core.telegram.org/type/SuggestedPost](https://core.telegram.org/type/SuggestedPost)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`suggestedPost`](../../constructor/suggestedPost/README.md) | `#0e8e37e5` | Contains info about a suggested post |

## Signature

```tl
suggestedPost#e8e37e5 flags:# accepted:flags.1?true rejected:flags.2?true price:flags.3?StarsAmount schedule_date:flags.0?int = SuggestedPost;
```

## Used by

### Accepted by 4

[`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.saveDraft`](../../method/messages.saveDraft/README.md) , [`messages.sendMedia`](../../method/messages.sendMedia/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md)

### Contained in 2

[`draftMessage`](../../constructor/draftMessage/README.md) , [`message`](../../constructor/message/README.md)

## Layer history

* [Layer 206](../../layer/206/README.md) : Added
