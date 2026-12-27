[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getAvailableReactions

# messages.getAvailableReactions

Obtain available message reactions

```tl
messages.getAvailableReactions#18dea0ac hash:int = messages.AvailableReactions;
```

* ID : `#18dea0ac`
* Schema : API , Layer 233
* Added : [Layer 136](../../layer/136/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getAvailableReactions/](https://tl.liveproto.dev/method/messages.getAvailableReactions/)
* Telegram docs : [core.telegram.org/method/messages.getAvailableReactions](https://core.telegram.org/method/messages.getAvailableReactions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `int` | Required | Hash used for caching, for more info click here |

## Result

[`messages.AvailableReactions`](../../type/messages.AvailableReactions/README.md)

Constructors that can be returned : [`messages.availableReactionsNotModified`](../../constructor/messages.availableReactionsNotModified/README.md) , [`messages.availableReactions`](../../constructor/messages.availableReactions/README.md)

## Related

[`messages.setChatAvailableReactions`](../../method/messages.setChatAvailableReactions/README.md) , [`messages.getAvailableEffects`](../../method/messages.getAvailableEffects/README.md) , [`messages.getMessagesReactions`](../../method/messages.getMessagesReactions/README.md) , [`messages.getRecentReactions`](../../method/messages.getRecentReactions/README.md) , [`messages.getTopReactions`](../../method/messages.getTopReactions/README.md) , [`messages.getUnreadReactions`](../../method/messages.getUnreadReactions/README.md) , [`messages.getDefaultTagReactions`](../../method/messages.getDefaultTagReactions/README.md) , [`messages.getMessageReactionsList`](../../method/messages.getMessageReactionsList/README.md)

## Layer history

* [Layer 136](../../layer/136/README.md) : Added
