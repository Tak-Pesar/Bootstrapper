[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / favedStickers

# messages.favedStickers

Favorited stickers

```tl
messages.favedStickers#2cb51097 hash:long packs:Vector<StickerPack> stickers:Vector<Document> = messages.FavedStickers;
```

* ID : `#2cb51097`
* Schema : API , Layer 233
* Added : [Layer 71](../../layer/71/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.favedStickers/](https://tl.liveproto.dev/constructor/messages.favedStickers/)
* Telegram docs : [core.telegram.org/constructor/messages.favedStickers](https://core.telegram.org/constructor/messages.favedStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |
| `packs` | `Vector<`[`StickerPack`](../../type/StickerPack/README.md)`>` | Required | Emojis associated to stickers |
| `stickers` | `Vector<`[`Document`](../../type/Document/README.md)`>` | Required | Favorited stickers |

## Type

[`messages.FavedStickers`](../../type/messages.FavedStickers/README.md)

Other constructors of this type : [`messages.favedStickersNotModified`](../../constructor/messages.favedStickersNotModified/README.md)

## Related

[`messages.favedStickersNotModified`](../../constructor/messages.favedStickersNotModified/README.md) , [`messages.stickers`](../../constructor/messages.stickers/README.md) , [`messages.allStickers`](../../constructor/messages.allStickers/README.md) , [`messages.archivedStickers`](../../constructor/messages.archivedStickers/README.md) , [`messages.featuredStickers`](../../constructor/messages.featuredStickers/README.md) , [`messages.foundStickers`](../../constructor/messages.foundStickers/README.md) , [`messages.myStickers`](../../constructor/messages.myStickers/README.md) , [`messages.recentStickers`](../../constructor/messages.recentStickers/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 71](../../layer/71/README.md) : Added
