[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ChatReactions

# ChatReactions

Available chat reactions

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ChatReactions/](https://tl.liveproto.dev/type/ChatReactions/)
* Telegram docs : [core.telegram.org/type/ChatReactions](https://core.telegram.org/type/ChatReactions)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`chatReactionsNone`](../../constructor/chatReactionsNone/README.md) | `#eafc32bc` | No reactions are allowed |
| [`chatReactionsAll`](../../constructor/chatReactionsAll/README.md) | `#52928bca` | All reactions or all non-custom reactions are allowed |
| [`chatReactionsSome`](../../constructor/chatReactionsSome/README.md) | `#661d4037` | Some reactions are allowed |

## Signature

```tl
chatReactionsNone#eafc32bc = ChatReactions;
chatReactionsAll#52928bca flags:# allow_custom:flags.0?true = ChatReactions;
chatReactionsSome#661d4037 reactions:Vector<Reaction> = ChatReactions;
```

## Used by

### Accepted by 1

[`messages.setChatAvailableReactions`](../../method/messages.setChatAvailableReactions/README.md)

### Contained in 3

[`channelAdminLogEventActionChangeAvailableReactions`](../../constructor/channelAdminLogEventActionChangeAvailableReactions/README.md) , [`channelFull`](../../constructor/channelFull/README.md) , [`chatFull`](../../constructor/chatFull/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Added
