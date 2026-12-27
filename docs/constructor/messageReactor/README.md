[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageReactor

# messageReactor

Info about a user in the paid Star reactions leaderboard for a message

```tl
messageReactor#4ba3a95a flags:# top:flags.0?true my:flags.1?true anonymous:flags.2?true peer_id:flags.3?Peer count:int = MessageReactor;
```

* ID : `#4ba3a95a`
* Schema : API , Layer 233
* Added : [Layer 186](../../layer/186/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageReactor/](https://tl.liveproto.dev/constructor/messageReactor/)
* Telegram docs : [core.telegram.org/constructor/messageReactor](https://core.telegram.org/constructor/messageReactor)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `top` | `true` | Flag `flags.0` | If set, the reactor is one of the most active reactors; may be unset if the reactor is the current user |
| `my` | `true` | Flag `flags.1` | If set, this reactor is the current user |
| `anonymous` | `true` | Flag `flags.2` | If set, the reactor is anonymous |
| `peer_id` | [`Peer`](../../type/Peer/README.md) | Optional `flags.3` | Identifier of the peer that reacted: may be unset for anonymous reactors different from the current user (i.e. if the current user sent an anonymous reaction anonymous will be set but this field will also be set) |
| `count` | `int` | Required | The number of sent Telegram Stars |

## Type

[`MessageReactor`](../../type/MessageReactor/README.md)

## Related

[`message`](../../constructor/message/README.md) , [`draftMessage`](../../constructor/draftMessage/README.md) , [`encryptedMessage`](../../constructor/encryptedMessage/README.md) , [`ephemeralMessage`](../../constructor/ephemeralMessage/README.md) , [`messageEmpty`](../../constructor/messageEmpty/README.md) , [`messageRange`](../../constructor/messageRange/README.md) , [`messageReactions`](../../constructor/messageReactions/README.md) , [`messageReplies`](../../constructor/messageReplies/README.md)

## Layer history

* [Layer 186](../../layer/186/README.md) : Added
