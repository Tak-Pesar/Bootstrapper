[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / allStickers

# messages.allStickers

Info about all installed stickers

```tl
messages.allStickers#cdbbcebb hash:long sets:Vector<StickerSet> = messages.AllStickers;
```

* ID : `#cdbbcebb`
* Schema : API , Layer 233
* Added : [Layer 22](../../layer/22/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.allStickers/](https://tl.liveproto.dev/constructor/messages.allStickers/)
* Telegram docs : [core.telegram.org/constructor/messages.allStickers](https://core.telegram.org/constructor/messages.allStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |
| `sets` | `Vector<`[`StickerSet`](../../type/StickerSet/README.md)`>` | Required | All stickersets |

## Type

[`messages.AllStickers`](../../type/messages.AllStickers/README.md)

Other constructors of this type : [`messages.allStickersNotModified`](../../constructor/messages.allStickersNotModified/README.md)

## Related

[`messages.allStickersNotModified`](../../constructor/messages.allStickersNotModified/README.md) , [`messages.stickers`](../../constructor/messages.stickers/README.md) , [`messages.archivedStickers`](../../constructor/messages.archivedStickers/README.md) , [`messages.favedStickers`](../../constructor/messages.favedStickers/README.md) , [`messages.featuredStickers`](../../constructor/messages.featuredStickers/README.md) , [`messages.foundStickers`](../../constructor/messages.foundStickers/README.md) , [`messages.myStickers`](../../constructor/messages.myStickers/README.md) , [`messages.recentStickers`](../../constructor/messages.recentStickers/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 43](../../layer/43/README.md) : Changed
* [Layer 32](../../layer/32/README.md) : Changed
* [Layer 29](../../layer/29/README.md) : Changed
* [Layer 22](../../layer/22/README.md) : Added
