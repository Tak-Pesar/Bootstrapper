[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / foundStickersNotModified

# messages.foundStickersNotModified

No new stickers were found for the specified query

```tl
messages.foundStickersNotModified#6010c534 flags:# next_offset:flags.0?int = messages.FoundStickers;
```

* ID : `#6010c534`
* Schema : API , Layer 233
* Added : [Layer 195](../../layer/195/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.foundStickersNotModified/](https://tl.liveproto.dev/constructor/messages.foundStickersNotModified/)
* Telegram docs : [core.telegram.org/constructor/messages.foundStickersNotModified](https://core.telegram.org/constructor/messages.foundStickersNotModified)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `next_offset` | `int` | Optional `flags.0` | Offset for pagination |

## Type

[`messages.FoundStickers`](../../type/messages.FoundStickers/README.md)

Other constructors of this type : [`messages.foundStickers`](../../constructor/messages.foundStickers/README.md)

## Related

[`messages.foundStickerSetsNotModified`](../../constructor/messages.foundStickerSetsNotModified/README.md) , [`messages.stickersNotModified`](../../constructor/messages.stickersNotModified/README.md) , [`messages.allStickersNotModified`](../../constructor/messages.allStickersNotModified/README.md) , [`messages.favedStickersNotModified`](../../constructor/messages.favedStickersNotModified/README.md) , [`messages.featuredStickersNotModified`](../../constructor/messages.featuredStickersNotModified/README.md) , [`messages.recentStickersNotModified`](../../constructor/messages.recentStickersNotModified/README.md) , [`messages.stickerSetNotModified`](../../constructor/messages.stickerSetNotModified/README.md) , [`messages.foundStickers`](../../constructor/messages.foundStickers/README.md)

## Layer history

* [Layer 195](../../layer/195/README.md) : Added
