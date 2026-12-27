[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / savedReactionTag

# savedReactionTag

Info about a saved message reaction tag

```tl
savedReactionTag#cb6ff828 flags:# reaction:Reaction title:flags.0?string count:int = SavedReactionTag;
```

* ID : `#cb6ff828`
* Schema : API , Layer 233
* Added : [Layer 171](../../layer/171/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/savedReactionTag/](https://tl.liveproto.dev/constructor/savedReactionTag/)
* Telegram docs : [core.telegram.org/constructor/savedReactionTag](https://core.telegram.org/constructor/savedReactionTag)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `reaction` | [`Reaction`](../../type/Reaction/README.md) | Required | Reaction associated to the tag |
| `title` | `string` | Optional `flags.0` | Custom tag name assigned by the user (max 12 UTF-8 chars) |
| `count` | `int` | Required | Number of messages tagged with this tag |

## Type

[`SavedReactionTag`](../../type/SavedReactionTag/README.md)

## Related

[`updateSavedReactionTags`](../../constructor/updateSavedReactionTags/README.md) , [`availableReaction`](../../constructor/availableReaction/README.md) , [`messageReactions`](../../constructor/messageReactions/README.md) , [`reactionCount`](../../constructor/reactionCount/README.md) , [`reactionEmoji`](../../constructor/reactionEmoji/README.md) , [`reactionEmpty`](../../constructor/reactionEmpty/README.md) , [`reactionPaid`](../../constructor/reactionPaid/README.md) , [`savedDialog`](../../constructor/savedDialog/README.md)

## Layer history

* [Layer 171](../../layer/171/README.md) : Added
