[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / myStickers

# messages.myStickers

The list of stickersets owned by the current account

```tl
messages.myStickers#faff629d count:int sets:Vector<StickerSetCovered> = messages.MyStickers;
```

* ID : `#faff629d`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.myStickers/](https://tl.liveproto.dev/constructor/messages.myStickers/)
* Telegram docs : [core.telegram.org/constructor/messages.myStickers](https://core.telegram.org/constructor/messages.myStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `count` | `int` | Required | Total number of owned stickersets |
| `sets` | `Vector<`[`StickerSetCovered`](../../type/StickerSetCovered/README.md)`>` | Required | Stickersets |

## Type

[`messages.MyStickers`](../../type/messages.MyStickers/README.md)

## Related

[`messages.stickers`](../../constructor/messages.stickers/README.md) , [`messages.allStickers`](../../constructor/messages.allStickers/README.md) , [`messages.archivedStickers`](../../constructor/messages.archivedStickers/README.md) , [`messages.favedStickers`](../../constructor/messages.favedStickers/README.md) , [`messages.featuredStickers`](../../constructor/messages.featuredStickers/README.md) , [`messages.foundStickers`](../../constructor/messages.foundStickers/README.md) , [`messages.recentStickers`](../../constructor/messages.recentStickers/README.md) , [`messages.stickerSet`](../../constructor/messages.stickerSet/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
