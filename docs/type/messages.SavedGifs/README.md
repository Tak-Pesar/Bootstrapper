[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / SavedGifs

# messages.SavedGifs

Saved GIFs

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.SavedGifs/](https://tl.liveproto.dev/type/messages.SavedGifs/)
* Telegram docs : [core.telegram.org/type/messages.SavedGifs](https://core.telegram.org/type/messages.SavedGifs)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.savedGifsNotModified`](../../constructor/messages.savedGifsNotModified/README.md) | `#e8025ca2` | No new saved gifs were found |
| [`messages.savedGifs`](../../constructor/messages.savedGifs/README.md) | `#84a02a0d` | Saved gifs |

## Signature

```tl
messages.savedGifsNotModified#e8025ca2 = messages.SavedGifs;
messages.savedGifs#84a02a0d hash:long gifs:Vector<Document> = messages.SavedGifs;
```

## Used by

### Returned by 1

[`messages.getSavedGifs`](../../method/messages.getSavedGifs/README.md)

## Layer history

* [Layer 44](../../layer/44/README.md) : Added
