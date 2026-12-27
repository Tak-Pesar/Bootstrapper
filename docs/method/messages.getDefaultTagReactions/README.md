[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getDefaultTagReactions

# messages.getDefaultTagReactions

Fetch a default recommended list of saved message tag reactions

```tl
messages.getDefaultTagReactions#bdf93428 hash:long = messages.Reactions;
```

* ID : `#bdf93428`
* Schema : API , Layer 233
* Added : [Layer 171](../../layer/171/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getDefaultTagReactions/](https://tl.liveproto.dev/method/messages.getDefaultTagReactions/)
* Telegram docs : [core.telegram.org/method/messages.getDefaultTagReactions](https://core.telegram.org/method/messages.getDefaultTagReactions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`messages.Reactions`](../../type/messages.Reactions/README.md)

Constructors that can be returned : [`messages.reactionsNotModified`](../../constructor/messages.reactionsNotModified/README.md) , [`messages.reactions`](../../constructor/messages.reactions/README.md)

## Related

[`messages.getSavedReactionTags`](../../method/messages.getSavedReactionTags/README.md) , [`messages.setDefaultReaction`](../../method/messages.setDefaultReaction/README.md) , [`messages.updateSavedReactionTag`](../../method/messages.updateSavedReactionTag/README.md) , [`messages.getAvailableReactions`](../../method/messages.getAvailableReactions/README.md) , [`messages.getMessagesReactions`](../../method/messages.getMessagesReactions/README.md) , [`messages.getRecentReactions`](../../method/messages.getRecentReactions/README.md) , [`messages.getTopReactions`](../../method/messages.getTopReactions/README.md) , [`messages.getUnreadReactions`](../../method/messages.getUnreadReactions/README.md)

## Layer history

* [Layer 171](../../layer/171/README.md) : Added
