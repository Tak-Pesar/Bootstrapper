[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / uniqueStarGift

# payments.uniqueStarGift

Represents a collectible gift

```tl
payments.uniqueStarGift#416c56e8 gift:StarGift chats:Vector<Chat> users:Vector<User> = payments.UniqueStarGift;
```

* ID : `#416c56e8`
* Schema : API , Layer 233
* Added : [Layer 197](../../layer/197/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.uniqueStarGift/](https://tl.liveproto.dev/constructor/payments.uniqueStarGift/)
* Telegram docs : [core.telegram.org/constructor/payments.uniqueStarGift](https://core.telegram.org/constructor/payments.uniqueStarGift)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `gift` | [`StarGift`](../../type/StarGift/README.md) | Required | The [starGiftUnique](../../constructor/starGiftUnique/README.md) constructor |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chats mentioned in the gift field |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users mentioned in the gift field |

## Type

[`payments.UniqueStarGift`](../../type/payments.UniqueStarGift/README.md)

## Related

[`payments.uniqueStarGiftValueInfo`](../../constructor/payments.uniqueStarGiftValueInfo/README.md) , [`payments.starGifts`](../../constructor/payments.starGifts/README.md) , [`payments.resaleStarGifts`](../../constructor/payments.resaleStarGifts/README.md) , [`payments.savedStarGifts`](../../constructor/payments.savedStarGifts/README.md) , [`payments.starGiftCollections`](../../constructor/payments.starGiftCollections/README.md) , [`payments.paymentFormStarGift`](../../constructor/payments.paymentFormStarGift/README.md) , [`payments.starGiftActiveAuctions`](../../constructor/payments.starGiftActiveAuctions/README.md) , [`payments.starGiftAuctionState`](../../constructor/payments.starGiftAuctionState/README.md)

## Layer history

* [Layer 213](../../layer/213/README.md) : Changed
* [Layer 197](../../layer/197/README.md) : Added
