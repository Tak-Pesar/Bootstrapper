[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / FeaturedStickers

# messages.FeaturedStickers

Featured stickers

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.FeaturedStickers/](https://tl.liveproto.dev/type/messages.FeaturedStickers/)
* Telegram docs : [core.telegram.org/type/messages.FeaturedStickers](https://core.telegram.org/type/messages.FeaturedStickers)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.featuredStickersNotModified`](../../constructor/messages.featuredStickersNotModified/README.md) | `#c6dc0c66` | Featured stickers haven't changed |
| [`messages.featuredStickers`](../../constructor/messages.featuredStickers/README.md) | `#be382906` | Featured stickersets |

## Signature

```tl
messages.featuredStickersNotModified#c6dc0c66 count:int = messages.FeaturedStickers;
messages.featuredStickers#be382906 flags:# premium:flags.0?true hash:long count:int sets:Vector<StickerSetCovered> unread:Vector<long> = messages.FeaturedStickers;
```

## Used by

### Returned by 3

[`messages.getFeaturedEmojiStickers`](../../method/messages.getFeaturedEmojiStickers/README.md) , [`messages.getFeaturedStickers`](../../method/messages.getFeaturedStickers/README.md) , [`messages.getOldFeaturedStickers`](../../method/messages.getOldFeaturedStickers/README.md)

## Layer history

* [Layer 54](../../layer/54/README.md) : Added
