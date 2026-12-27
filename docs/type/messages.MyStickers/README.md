[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / MyStickers

# messages.MyStickers

The list of stickersets owned by the current account

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.MyStickers/](https://tl.liveproto.dev/type/messages.MyStickers/)
* Telegram docs : [core.telegram.org/type/messages.MyStickers](https://core.telegram.org/type/messages.MyStickers)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.myStickers`](../../constructor/messages.myStickers/README.md) | `#faff629d` | The list of stickersets owned by the current account |

## Signature

```tl
messages.myStickers#faff629d count:int sets:Vector<StickerSetCovered> = messages.MyStickers;
```

## Used by

### Returned by 1

[`messages.getMyStickers`](../../method/messages.getMyStickers/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
