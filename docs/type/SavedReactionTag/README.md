[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / SavedReactionTag

# SavedReactionTag

Info about a saved message reaction tag

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/SavedReactionTag/](https://tl.liveproto.dev/type/SavedReactionTag/)
* Telegram docs : [core.telegram.org/type/SavedReactionTag](https://core.telegram.org/type/SavedReactionTag)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`savedReactionTag`](../../constructor/savedReactionTag/README.md) | `#cb6ff828` | Info about a saved message reaction tag |

## Signature

```tl
savedReactionTag#cb6ff828 flags:# reaction:Reaction title:flags.0?string count:int = SavedReactionTag;
```

## Used by

### Contained in 1

[`messages.savedReactionTags`](../../constructor/messages.savedReactionTags/README.md)

## Layer history

* [Layer 171](../../layer/171/README.md) : Added
