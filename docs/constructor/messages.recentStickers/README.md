[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / recentStickers

# messages.recentStickers

Recently used stickers

```tl
messages.recentStickers#88d37c56 hash:long packs:Vector<StickerPack> stickers:Vector<Document> dates:Vector<int> = messages.RecentStickers;
```

* ID : `#88d37c56`
* Schema : API , Layer 233
* Added : [Layer 54](../../layer/54/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.recentStickers/](https://tl.liveproto.dev/constructor/messages.recentStickers/)
* Telegram docs : [core.telegram.org/constructor/messages.recentStickers](https://core.telegram.org/constructor/messages.recentStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here |
| `packs` | `Vector<`[`StickerPack`](../../type/StickerPack/README.md)`>` | Required | Emojis associated to stickers |
| `stickers` | `Vector<`[`Document`](../../type/Document/README.md)`>` | Required | Recent stickers |
| `dates` | `Vector<int>` | Required | When was each sticker last used |

## Type

[`messages.RecentStickers`](../../type/messages.RecentStickers/README.md)

Other constructors of this type : [`messages.recentStickersNotModified`](../../constructor/messages.recentStickersNotModified/README.md)

## Related

[`messages.recentStickersNotModified`](../../constructor/messages.recentStickersNotModified/README.md) , [`messages.stickers`](../../constructor/messages.stickers/README.md) , [`messages.allStickers`](../../constructor/messages.allStickers/README.md) , [`messages.archivedStickers`](../../constructor/messages.archivedStickers/README.md) , [`messages.favedStickers`](../../constructor/messages.favedStickers/README.md) , [`messages.featuredStickers`](../../constructor/messages.featuredStickers/README.md) , [`messages.foundStickers`](../../constructor/messages.foundStickers/README.md) , [`messages.myStickers`](../../constructor/messages.myStickers/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 54](../../layer/54/README.md) : Added
