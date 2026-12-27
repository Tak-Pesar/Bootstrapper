[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getOldFeaturedStickers

# messages.getOldFeaturedStickers

Method for fetching previously featured stickers

```tl
messages.getOldFeaturedStickers#7ed094a1 offset:int limit:int hash:long = messages.FeaturedStickers;
```

* ID : `#7ed094a1`
* Schema : API , Layer 233
* Added : [Layer 112](../../layer/112/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getOldFeaturedStickers/](https://tl.liveproto.dev/method/messages.getOldFeaturedStickers/)
* Telegram docs : [core.telegram.org/method/messages.getOldFeaturedStickers](https://core.telegram.org/method/messages.getOldFeaturedStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `offset` | `int` | Required | Offset |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |
| `hash` | `long` | Required | Hash used for caching, for more info click here |

## Result

[`messages.FeaturedStickers`](../../type/messages.FeaturedStickers/README.md)

Constructors that can be returned : [`messages.featuredStickersNotModified`](../../constructor/messages.featuredStickersNotModified/README.md) , [`messages.featuredStickers`](../../constructor/messages.featuredStickers/README.md)

## Related

[`messages.getFeaturedStickers`](../../method/messages.getFeaturedStickers/README.md) , [`messages.getFeaturedEmojiStickers`](../../method/messages.getFeaturedEmojiStickers/README.md) , [`messages.readFeaturedStickers`](../../method/messages.readFeaturedStickers/README.md) , [`messages.getStickers`](../../method/messages.getStickers/README.md) , [`messages.getAllStickers`](../../method/messages.getAllStickers/README.md) , [`messages.getArchivedStickers`](../../method/messages.getArchivedStickers/README.md) , [`messages.getAttachedStickers`](../../method/messages.getAttachedStickers/README.md) , [`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 112](../../layer/112/README.md) : Added
