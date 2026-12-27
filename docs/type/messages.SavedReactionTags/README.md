[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / SavedReactionTags

# messages.SavedReactionTags

List of reaction tag names assigned by the user

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.SavedReactionTags/](https://tl.liveproto.dev/type/messages.SavedReactionTags/)
* Telegram docs : [core.telegram.org/type/messages.SavedReactionTags](https://core.telegram.org/type/messages.SavedReactionTags)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.savedReactionTagsNotModified`](../../constructor/messages.savedReactionTagsNotModified/README.md) | `#889b59ef` | The list of reaction tag names assigned by the user hasn't changed |
| [`messages.savedReactionTags`](../../constructor/messages.savedReactionTags/README.md) | `#3259950a` | List of reaction tag names assigned by the user |

## Signature

```tl
messages.savedReactionTagsNotModified#889b59ef = messages.SavedReactionTags;
messages.savedReactionTags#3259950a tags:Vector<SavedReactionTag> hash:long = messages.SavedReactionTags;
```

## Used by

### Returned by 1

[`messages.getSavedReactionTags`](../../method/messages.getSavedReactionTags/README.md)

## Layer history

* [Layer 171](../../layer/171/README.md) : Added
