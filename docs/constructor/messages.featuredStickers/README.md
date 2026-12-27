[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / featuredStickers

# messages.featuredStickers

Featured stickersets

```tl
messages.featuredStickers#be382906 flags:# premium:flags.0?true hash:long count:int sets:Vector<StickerSetCovered> unread:Vector<long> = messages.FeaturedStickers;
```

* ID : `#be382906`
* Schema : API , Layer 233
* Added : [Layer 54](../../layer/54/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.featuredStickers/](https://tl.liveproto.dev/constructor/messages.featuredStickers/)
* Telegram docs : [core.telegram.org/constructor/messages.featuredStickers](https://core.telegram.org/constructor/messages.featuredStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `premium` | `true` | Flag `flags.0` | Whether this is a premium stickerset |
| `hash` | `long` | Required | Hash used for caching, for more info click here |
| `count` | `int` | Required | Total number of featured stickers |
| `sets` | `Vector<`[`StickerSetCovered`](../../type/StickerSetCovered/README.md)`>` | Required | Featured stickersets |
| `unread` | `Vector<long>` | Required | IDs of new featured stickersets |

## Type

[`messages.FeaturedStickers`](../../type/messages.FeaturedStickers/README.md)

Other constructors of this type : [`messages.featuredStickersNotModified`](../../constructor/messages.featuredStickersNotModified/README.md)

## Related

[`messages.featuredStickersNotModified`](../../constructor/messages.featuredStickersNotModified/README.md) , [`messages.stickers`](../../constructor/messages.stickers/README.md) , [`messages.allStickers`](../../constructor/messages.allStickers/README.md) , [`messages.archivedStickers`](../../constructor/messages.archivedStickers/README.md) , [`messages.favedStickers`](../../constructor/messages.favedStickers/README.md) , [`messages.foundStickers`](../../constructor/messages.foundStickers/README.md) , [`messages.myStickers`](../../constructor/messages.myStickers/README.md) , [`messages.recentStickers`](../../constructor/messages.recentStickers/README.md)

## Layer history

* [Layer 144](../../layer/144/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 112](../../layer/112/README.md) : Changed
* [Layer 54](../../layer/54/README.md) : Added
