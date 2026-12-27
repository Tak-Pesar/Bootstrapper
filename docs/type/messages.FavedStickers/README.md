[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / FavedStickers

# messages.FavedStickers

Favorited stickers

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.FavedStickers/](https://tl.liveproto.dev/type/messages.FavedStickers/)
* Telegram docs : [core.telegram.org/type/messages.FavedStickers](https://core.telegram.org/type/messages.FavedStickers)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.favedStickersNotModified`](../../constructor/messages.favedStickersNotModified/README.md) | `#9e8fa6d3` | No new favorited stickers were found |
| [`messages.favedStickers`](../../constructor/messages.favedStickers/README.md) | `#2cb51097` | Favorited stickers |

## Signature

```tl
messages.favedStickersNotModified#9e8fa6d3 = messages.FavedStickers;
messages.favedStickers#2cb51097 hash:long packs:Vector<StickerPack> stickers:Vector<Document> = messages.FavedStickers;
```

## Used by

### Returned by 1

[`messages.getFavedStickers`](../../method/messages.getFavedStickers/README.md)

## Layer history

* [Layer 71](../../layer/71/README.md) : Added
