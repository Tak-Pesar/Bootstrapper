[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / FoundStickers

# messages.FoundStickers

Found stickers

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.FoundStickers/](https://tl.liveproto.dev/type/messages.FoundStickers/)
* Telegram docs : [core.telegram.org/type/messages.FoundStickers](https://core.telegram.org/type/messages.FoundStickers)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.foundStickersNotModified`](../../constructor/messages.foundStickersNotModified/README.md) | `#6010c534` | No new stickers were found for the specified query |
| [`messages.foundStickers`](../../constructor/messages.foundStickers/README.md) | `#82c9e290` | Found stickers |

## Signature

```tl
messages.foundStickersNotModified#6010c534 flags:# next_offset:flags.0?int = messages.FoundStickers;
messages.foundStickers#82c9e290 flags:# next_offset:flags.0?int hash:long stickers:Vector<Document> = messages.FoundStickers;
```

## Used by

### Returned by 1

[`messages.searchStickers`](../../method/messages.searchStickers/README.md)

## Layer history

* [Layer 195](../../layer/195/README.md) : Added
