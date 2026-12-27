[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / Stickers

# messages.Stickers

Stickers

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.Stickers/](https://tl.liveproto.dev/type/messages.Stickers/)
* Telegram docs : [core.telegram.org/type/messages.Stickers](https://core.telegram.org/type/messages.Stickers)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.stickersNotModified`](../../constructor/messages.stickersNotModified/README.md) | `#f1749a22` | No new stickers were found for the given query |
| [`messages.stickers`](../../constructor/messages.stickers/README.md) | `#30a6ec7e` | Found stickers |

## Signature

```tl
messages.stickersNotModified#f1749a22 = messages.Stickers;
messages.stickers#30a6ec7e hash:long stickers:Vector<Document> = messages.Stickers;
```

## Used by

### Returned by 1

[`messages.getStickers`](../../method/messages.getStickers/README.md)

## Layer history

* [Layer 25](../../layer/25/README.md) : Added
