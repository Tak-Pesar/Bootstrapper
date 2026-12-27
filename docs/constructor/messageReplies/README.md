[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageReplies

# messageReplies

Info about the comment section of a channel post, a simple message thread, a forum topic, or a direct messages topic (all features ultimately based on message threads)

```tl
messageReplies#83d60fc2 flags:# comments:flags.0?true replies:int replies_pts:int recent_repliers:flags.1?Vector<Peer> channel_id:flags.0?long max_id:flags.2?int read_max_id:flags.3?int = MessageReplies;
```

* ID : `#83d60fc2`
* Schema : API , Layer 233
* Added : [Layer 119](../../layer/119/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageReplies/](https://tl.liveproto.dev/constructor/messageReplies/)
* Telegram docs : [core.telegram.org/constructor/messageReplies](https://core.telegram.org/constructor/messageReplies)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `comments` | `true` | Flag `flags.0` | Whether this constructor contains information about the comment section of a channel post, or a simple message thread |
| `replies` | `int` | Required | Contains the total number of replies in this thread or comment section |
| `replies_pts` | `int` | Required | PTS of the message that started this thread |
| `recent_repliers` | `Vector<`[`Peer`](../../type/Peer/README.md)`>` | Optional `flags.1` | For channel post comments, contains information about the last few comment posters for a specific thread, to show a small list of commenter profile pictures in client previews |
| `channel_id` | `long` | Optional `flags.0` | For channel post comments, contains the ID of the associated discussion supergroup |
| `max_id` | `int` | Optional `flags.2` | ID of the latest message in this thread or comment section |
| `read_max_id` | `int` | Optional `flags.3` | Contains the ID of the latest read message in this thread or comment section |

## Type

[`MessageReplies`](../../type/MessageReplies/README.md)

## Related

[`message`](../../constructor/message/README.md) , [`draftMessage`](../../constructor/draftMessage/README.md) , [`encryptedMessage`](../../constructor/encryptedMessage/README.md) , [`ephemeralMessage`](../../constructor/ephemeralMessage/README.md) , [`messageEmpty`](../../constructor/messageEmpty/README.md) , [`messageRange`](../../constructor/messageRange/README.md) , [`messageReactions`](../../constructor/messageReactions/README.md) , [`messageReactor`](../../constructor/messageReactor/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 119](../../layer/119/README.md) : Added
