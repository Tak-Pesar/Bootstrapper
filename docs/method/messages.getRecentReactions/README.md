[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getRecentReactions

# messages.getRecentReactions

Get recently used message reactions

```tl
messages.getRecentReactions#39461db2 limit:int hash:long = messages.Reactions;
```

* ID : `#39461db2`
* Schema : API , Layer 233
* Added : [Layer 145](../../layer/145/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getRecentReactions/](https://tl.liveproto.dev/method/messages.getRecentReactions/)
* Telegram docs : [core.telegram.org/method/messages.getRecentReactions](https://core.telegram.org/method/messages.getRecentReactions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`messages.Reactions`](../../type/messages.Reactions/README.md)

Constructors that can be returned : [`messages.reactionsNotModified`](../../constructor/messages.reactionsNotModified/README.md) , [`messages.reactions`](../../constructor/messages.reactions/README.md)

## Related

[`messages.clearRecentReactions`](../../method/messages.clearRecentReactions/README.md) , [`messages.getAvailableReactions`](../../method/messages.getAvailableReactions/README.md) , [`messages.getMessagesReactions`](../../method/messages.getMessagesReactions/README.md) , [`messages.getRecentLocations`](../../method/messages.getRecentLocations/README.md) , [`messages.getRecentStickers`](../../method/messages.getRecentStickers/README.md) , [`messages.getTopReactions`](../../method/messages.getTopReactions/README.md) , [`messages.getUnreadReactions`](../../method/messages.getUnreadReactions/README.md) , [`messages.getDefaultTagReactions`](../../method/messages.getDefaultTagReactions/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Added
