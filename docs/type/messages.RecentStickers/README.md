[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / RecentStickers

# messages.RecentStickers

Recent stickers

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.RecentStickers/](https://tl.liveproto.dev/type/messages.RecentStickers/)
* Telegram docs : [core.telegram.org/type/messages.RecentStickers](https://core.telegram.org/type/messages.RecentStickers)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.recentStickersNotModified`](../../constructor/messages.recentStickersNotModified/README.md) | `#0b17f890` | No new recent sticker was found |
| [`messages.recentStickers`](../../constructor/messages.recentStickers/README.md) | `#88d37c56` | Recently used stickers |

## Signature

```tl
messages.recentStickersNotModified#b17f890 = messages.RecentStickers;
messages.recentStickers#88d37c56 hash:long packs:Vector<StickerPack> stickers:Vector<Document> dates:Vector<int> = messages.RecentStickers;
```

## Used by

### Returned by 1

[`messages.getRecentStickers`](../../method/messages.getRecentStickers/README.md)

## Layer history

* [Layer 54](../../layer/54/README.md) : Added
