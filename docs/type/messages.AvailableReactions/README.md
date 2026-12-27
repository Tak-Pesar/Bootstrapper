[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / AvailableReactions

# messages.AvailableReactions

Animations and metadata associated with message reactions

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.AvailableReactions/](https://tl.liveproto.dev/type/messages.AvailableReactions/)
* Telegram docs : [core.telegram.org/type/messages.AvailableReactions](https://core.telegram.org/type/messages.AvailableReactions)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.availableReactionsNotModified`](../../constructor/messages.availableReactionsNotModified/README.md) | `#9f071957` | No new reactions are available |
| [`messages.availableReactions`](../../constructor/messages.availableReactions/README.md) | `#768e3aad` | Animations and metadata associated with message reactions |

## Signature

```tl
messages.availableReactionsNotModified#9f071957 = messages.AvailableReactions;
messages.availableReactions#768e3aad hash:int reactions:Vector<AvailableReaction> = messages.AvailableReactions;
```

## Used by

### Returned by 1

[`messages.getAvailableReactions`](../../method/messages.getAvailableReactions/README.md)

## Layer history

* [Layer 136](../../layer/136/README.md) : Added
