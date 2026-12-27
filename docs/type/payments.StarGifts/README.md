[Overview](../../README.md) / [Types](../../types.md) / [payments](../../types.md#payments) / StarGifts

# payments.StarGifts

Available gifts

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/payments.StarGifts/](https://tl.liveproto.dev/type/payments.StarGifts/)
* Telegram docs : [core.telegram.org/type/payments.StarGifts](https://core.telegram.org/type/payments.StarGifts)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`payments.starGiftsNotModified`](../../constructor/payments.starGiftsNotModified/README.md) | `#a388a368` | The list of available gifts hasn't changed |
| [`payments.starGifts`](../../constructor/payments.starGifts/README.md) | `#2ed82995` | Available gifts |

## Signature

```tl
payments.starGiftsNotModified#a388a368 = payments.StarGifts;
payments.starGifts#2ed82995 hash:int gifts:Vector<StarGift> chats:Vector<Chat> users:Vector<User> = payments.StarGifts;
```

## Used by

### Returned by 1

[`payments.getStarGifts`](../../method/payments.getStarGifts/README.md)

## Layer history

* [Layer 189](../../layer/189/README.md) : Added
