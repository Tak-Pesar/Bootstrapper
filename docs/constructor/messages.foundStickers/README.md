[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / foundStickers

# messages.foundStickers

Found stickers

```tl
messages.foundStickers#82c9e290 flags:# next_offset:flags.0?int hash:long stickers:Vector<Document> = messages.FoundStickers;
```

* ID : `#82c9e290`
* Schema : API , Layer 233
* Added : [Layer 195](../../layer/195/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.foundStickers/](https://tl.liveproto.dev/constructor/messages.foundStickers/)
* Telegram docs : [core.telegram.org/constructor/messages.foundStickers](https://core.telegram.org/constructor/messages.foundStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `next_offset` | `int` | Optional `flags.0` | Offset for pagination |
| `hash` | `long` | Required | Hash used for caching, for more info click here |
| `stickers` | `Vector<`[`Document`](../../type/Document/README.md)`>` | Required | Found stickers |

## Type

[`messages.FoundStickers`](../../type/messages.FoundStickers/README.md)

Other constructors of this type : [`messages.foundStickersNotModified`](../../constructor/messages.foundStickersNotModified/README.md)

## Related

[`messages.foundStickerSets`](../../constructor/messages.foundStickerSets/README.md) , [`messages.foundStickersNotModified`](../../constructor/messages.foundStickersNotModified/README.md) , [`messages.foundStickerSetsNotModified`](../../constructor/messages.foundStickerSetsNotModified/README.md) , [`messages.stickers`](../../constructor/messages.stickers/README.md) , [`messages.allStickers`](../../constructor/messages.allStickers/README.md) , [`messages.archivedStickers`](../../constructor/messages.archivedStickers/README.md) , [`messages.favedStickers`](../../constructor/messages.favedStickers/README.md) , [`messages.featuredStickers`](../../constructor/messages.featuredStickers/README.md)

## Layer history

* [Layer 195](../../layer/195/README.md) : Added
