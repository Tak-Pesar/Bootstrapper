[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / readFeaturedStickers

# messages.readFeaturedStickers

Mark new featured stickers as read

```tl
messages.readFeaturedStickers#5b118126 id:Vector<long> = Bool;
```

* ID : `#5b118126`
* Schema : API , Layer 233
* Added : [Layer 54](../../layer/54/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.readFeaturedStickers/](https://tl.liveproto.dev/method/messages.readFeaturedStickers/)
* Telegram docs : [core.telegram.org/method/messages.readFeaturedStickers](https://core.telegram.org/method/messages.readFeaturedStickers)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `Vector<long>` | Required | IDs of stickersets to mark as read |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`messages.getFeaturedStickers`](../../method/messages.getFeaturedStickers/README.md) , [`messages.getFeaturedEmojiStickers`](../../method/messages.getFeaturedEmojiStickers/README.md) , [`messages.getOldFeaturedStickers`](../../method/messages.getOldFeaturedStickers/README.md) , [`messages.faveSticker`](../../method/messages.faveSticker/README.md) , [`messages.getStickers`](../../method/messages.getStickers/README.md) , [`messages.searchStickers`](../../method/messages.searchStickers/README.md) , [`messages.clearRecentStickers`](../../method/messages.clearRecentStickers/README.md) , [`messages.getAllStickers`](../../method/messages.getAllStickers/README.md)

## Layer history

* [Layer 56](../../layer/56/README.md) : Changed
* [Layer 54](../../layer/54/README.md) : Added
