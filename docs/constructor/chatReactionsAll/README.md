[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / chatReactionsAll

# chatReactionsAll

All reactions or all non-custom reactions are allowed

```tl
chatReactionsAll#52928bca flags:# allow_custom:flags.0?true = ChatReactions;
```

* ID : `#52928bca`
* Schema : API , Layer 233
* Added : [Layer 145](../../layer/145/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/chatReactionsAll/](https://tl.liveproto.dev/constructor/chatReactionsAll/)
* Telegram docs : [core.telegram.org/constructor/chatReactionsAll](https://core.telegram.org/constructor/chatReactionsAll)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `allow_custom` | `true` | Flag `flags.0` | Whether to allow custom reactions |

## Type

[`ChatReactions`](../../type/ChatReactions/README.md)

Other constructors of this type : [`chatReactionsNone`](../../constructor/chatReactionsNone/README.md) , [`chatReactionsSome`](../../constructor/chatReactionsSome/README.md)

## Related

[`chatReactionsNone`](../../constructor/chatReactionsNone/README.md) , [`chatReactionsSome`](../../constructor/chatReactionsSome/README.md) , [`reactionNotificationsFromAll`](../../constructor/reactionNotificationsFromAll/README.md) , [`chat`](../../constructor/chat/README.md) , [`availableReaction`](../../constructor/availableReaction/README.md) , [`chatEmpty`](../../constructor/chatEmpty/README.md) , [`chatForbidden`](../../constructor/chatForbidden/README.md) , [`chatFull`](../../constructor/chatFull/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Added
