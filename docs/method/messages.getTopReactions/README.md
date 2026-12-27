[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getTopReactions

# messages.getTopReactions

Got popular message reactions

```tl
messages.getTopReactions#bb8125ba limit:int hash:long = messages.Reactions;
```

* ID : `#bb8125ba`
* Schema : API , Layer 233
* Added : [Layer 145](../../layer/145/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getTopReactions/](https://tl.liveproto.dev/method/messages.getTopReactions/)
* Telegram docs : [core.telegram.org/method/messages.getTopReactions](https://core.telegram.org/method/messages.getTopReactions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`messages.Reactions`](../../type/messages.Reactions/README.md)

Constructors that can be returned : [`messages.reactionsNotModified`](../../constructor/messages.reactionsNotModified/README.md) , [`messages.reactions`](../../constructor/messages.reactions/README.md)

## Related

[`messages.getAvailableReactions`](../../method/messages.getAvailableReactions/README.md) , [`messages.getMessagesReactions`](../../method/messages.getMessagesReactions/README.md) , [`messages.getRecentReactions`](../../method/messages.getRecentReactions/README.md) , [`messages.getUnreadReactions`](../../method/messages.getUnreadReactions/README.md) , [`messages.getDefaultTagReactions`](../../method/messages.getDefaultTagReactions/README.md) , [`messages.getMessageReactionsList`](../../method/messages.getMessageReactionsList/README.md) , [`messages.getPaidReactionPrivacy`](../../method/messages.getPaidReactionPrivacy/README.md) , [`messages.getSavedReactionTags`](../../method/messages.getSavedReactionTags/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Added
