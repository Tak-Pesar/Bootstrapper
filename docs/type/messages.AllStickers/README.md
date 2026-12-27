[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / AllStickers

# messages.AllStickers

All stickers

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.AllStickers/](https://tl.liveproto.dev/type/messages.AllStickers/)
* Telegram docs : [core.telegram.org/type/messages.AllStickers](https://core.telegram.org/type/messages.AllStickers)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.allStickersNotModified`](../../constructor/messages.allStickersNotModified/README.md) | `#e86602c3` | Info about all installed stickers hasn't changed |
| [`messages.allStickers`](../../constructor/messages.allStickers/README.md) | `#cdbbcebb` | Info about all installed stickers |

## Signature

```tl
messages.allStickersNotModified#e86602c3 = messages.AllStickers;
messages.allStickers#cdbbcebb hash:long sets:Vector<StickerSet> = messages.AllStickers;
```

## Used by

### Returned by 3

[`messages.getAllStickers`](../../method/messages.getAllStickers/README.md) , [`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md) , [`messages.getMaskStickers`](../../method/messages.getMaskStickers/README.md)

## Layer history

* [Layer 22](../../layer/22/README.md) : Added
