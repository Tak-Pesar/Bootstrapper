[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / starGifts

# payments.starGifts

Available gifts

```tl
payments.starGifts#2ed82995 hash:int gifts:Vector<StarGift> chats:Vector<Chat> users:Vector<User> = payments.StarGifts;
```

* ID : `#2ed82995`
* Schema : API , Layer 233
* Added : [Layer 189](../../layer/189/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.starGifts/](https://tl.liveproto.dev/constructor/payments.starGifts/)
* Telegram docs : [core.telegram.org/constructor/payments.starGifts](https://core.telegram.org/constructor/payments.starGifts)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `int` | Required | Hash used for caching, for more info click here |
| `gifts` | `Vector<`[`StarGift`](../../type/StarGift/README.md)`>` | Required | List of available gifts |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chats mentioned in the gifts field |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users mentioned in the gifts field |

## Type

[`payments.StarGifts`](../../type/payments.StarGifts/README.md)

Other constructors of this type : [`payments.starGiftsNotModified`](../../constructor/payments.starGiftsNotModified/README.md)

## Related

[`payments.resaleStarGifts`](../../constructor/payments.resaleStarGifts/README.md) , [`payments.savedStarGifts`](../../constructor/payments.savedStarGifts/README.md) , [`payments.starGiftCollections`](../../constructor/payments.starGiftCollections/README.md) , [`payments.uniqueStarGift`](../../constructor/payments.uniqueStarGift/README.md) , [`payments.paymentFormStarGift`](../../constructor/payments.paymentFormStarGift/README.md) , [`payments.starGiftActiveAuctions`](../../constructor/payments.starGiftActiveAuctions/README.md) , [`payments.starGiftAuctionState`](../../constructor/payments.starGiftAuctionState/README.md) , [`payments.starGiftDepositPayload`](../../constructor/payments.starGiftDepositPayload/README.md)

## Layer history

* [Layer 207](../../layer/207/README.md) : Changed
* [Layer 189](../../layer/189/README.md) : Added
