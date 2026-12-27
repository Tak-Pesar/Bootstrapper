[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getSavedReactionTags

# messages.getSavedReactionTags

Fetch the full list of saved message tags created by the user

```tl
messages.getSavedReactionTags#3637e05b flags:# peer:flags.0?InputPeer hash:long = messages.SavedReactionTags;
```

* ID : `#3637e05b`
* Schema : API , Layer 233
* Added : [Layer 171](../../layer/171/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getSavedReactionTags/](https://tl.liveproto.dev/method/messages.getSavedReactionTags/)
* Telegram docs : [core.telegram.org/method/messages.getSavedReactionTags](https://core.telegram.org/method/messages.getSavedReactionTags)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.0` | If set, returns tags only used in the specified saved message dialog |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`messages.SavedReactionTags`](../../type/messages.SavedReactionTags/README.md)

Constructors that can be returned : [`messages.savedReactionTagsNotModified`](../../constructor/messages.savedReactionTagsNotModified/README.md) , [`messages.savedReactionTags`](../../constructor/messages.savedReactionTags/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.updateSavedReactionTag`](../../method/messages.updateSavedReactionTag/README.md) , [`messages.getDefaultTagReactions`](../../method/messages.getDefaultTagReactions/README.md) , [`messages.getAvailableReactions`](../../method/messages.getAvailableReactions/README.md) , [`messages.getMessagesReactions`](../../method/messages.getMessagesReactions/README.md) , [`messages.getRecentReactions`](../../method/messages.getRecentReactions/README.md) , [`messages.getSavedDialogs`](../../method/messages.getSavedDialogs/README.md) , [`messages.getSavedGifs`](../../method/messages.getSavedGifs/README.md) , [`messages.getSavedHistory`](../../method/messages.getSavedHistory/README.md)

## Layer history

* [Layer 173](../../layer/173/README.md) : Changed
* [Layer 171](../../layer/171/README.md) : Added
