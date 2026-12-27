[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / FoundStickerSets

# messages.FoundStickerSets

Found stickersets

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.FoundStickerSets/](https://tl.liveproto.dev/type/messages.FoundStickerSets/)
* Telegram docs : [core.telegram.org/type/messages.FoundStickerSets](https://core.telegram.org/type/messages.FoundStickerSets)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.foundStickerSetsNotModified`](../../constructor/messages.foundStickerSetsNotModified/README.md) | `#0d54b65d` | No further results were found |
| [`messages.foundStickerSets`](../../constructor/messages.foundStickerSets/README.md) | `#8af09dd2` | Found stickersets |

## Signature

```tl
messages.foundStickerSetsNotModified#d54b65d = messages.FoundStickerSets;
messages.foundStickerSets#8af09dd2 hash:long sets:Vector<StickerSetCovered> = messages.FoundStickerSets;
```

## Used by

### Returned by 2

[`messages.searchEmojiStickerSets`](../../method/messages.searchEmojiStickerSets/README.md) , [`messages.searchStickerSets`](../../method/messages.searchStickerSets/README.md)

## Layer history

* [Layer 76](../../layer/76/README.md) : Added
