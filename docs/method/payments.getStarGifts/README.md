[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getStarGifts

# payments.getStarGifts

Get a list of available gifts, see here for more info

```tl
payments.getStarGifts#c4563590 hash:int = payments.StarGifts;
```

* ID : `#c4563590`
* Schema : API , Layer 233
* Added : [Layer 189](../../layer/189/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getStarGifts/](https://tl.liveproto.dev/method/payments.getStarGifts/)
* Telegram docs : [core.telegram.org/method/payments.getStarGifts](https://core.telegram.org/method/payments.getStarGifts)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `int` | Required | Hash used for caching, for more info click here.The hash may be generated locally by using the ids of the returned or stored sticker starGifts |

## Result

[`payments.StarGifts`](../../type/payments.StarGifts/README.md)

Constructors that can be returned : [`payments.starGiftsNotModified`](../../constructor/payments.starGiftsNotModified/README.md) , [`payments.starGifts`](../../constructor/payments.starGifts/README.md)

## Related

[`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md) , [`payments.getResaleStarGifts`](../../method/payments.getResaleStarGifts/README.md) , [`payments.getSavedStarGift`](../../method/payments.getSavedStarGift/README.md) , [`payments.getSavedStarGifts`](../../method/payments.getSavedStarGifts/README.md) , [`payments.getStarGiftCollections`](../../method/payments.getStarGiftCollections/README.md) , [`payments.getStarsGiftOptions`](../../method/payments.getStarsGiftOptions/README.md) , [`payments.getUniqueStarGift`](../../method/payments.getUniqueStarGift/README.md) , [`payments.getStarGiftActiveAuctions`](../../method/payments.getStarGiftActiveAuctions/README.md)

## Layer history

* [Layer 189](../../layer/189/README.md) : Added
