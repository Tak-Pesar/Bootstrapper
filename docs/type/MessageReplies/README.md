[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / MessageReplies

# MessageReplies

Info about post comments (for channels) or message replies (for groups)

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/MessageReplies/](https://tl.liveproto.dev/type/MessageReplies/)
* Telegram docs : [core.telegram.org/type/MessageReplies](https://core.telegram.org/type/MessageReplies)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messageReplies`](../../constructor/messageReplies/README.md) | `#83d60fc2` | Info about the comment section of a channel post, a simple message thread, a forum topic, or a direct messages topic (all features ultimately based o… |

## Signature

```tl
messageReplies#83d60fc2 flags:# comments:flags.0?true replies:int replies_pts:int recent_repliers:flags.1?Vector<Peer> channel_id:flags.0?long max_id:flags.2?int read_max_id:flags.3?int = MessageReplies;
```

## Used by

### Contained in 2

[`message`](../../constructor/message/README.md) , [`messageViews`](../../constructor/messageViews/README.md)

## Layer history

* [Layer 119](../../layer/119/README.md) : Added
