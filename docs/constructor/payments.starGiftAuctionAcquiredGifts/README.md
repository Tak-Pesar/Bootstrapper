[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / starGiftAuctionAcquiredGifts

# payments.starGiftAuctionAcquiredGifts

Describes all the gifts that the current user won in an auction

```tl
payments.starGiftAuctionAcquiredGifts#7d5bd1f0 gifts:Vector<StarGiftAuctionAcquiredGift> users:Vector<User> chats:Vector<Chat> = payments.StarGiftAuctionAcquiredGifts;
```

* ID : `#7d5bd1f0`
* Schema : API , Layer 233
* Added : [Layer 218](../../layer/218/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.starGiftAuctionAcquiredGifts/](https://tl.liveproto.dev/constructor/payments.starGiftAuctionAcquiredGifts/)
* Telegram docs : [core.telegram.org/constructor/payments.starGiftAuctionAcquiredGifts](https://core.telegram.org/constructor/payments.starGiftAuctionAcquiredGifts)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `gifts` | `Vector<`[`StarGiftAuctionAcquiredGift`](../../type/StarGiftAuctionAcquiredGift/README.md)`>` | Required | The gifts |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |

## Type

[`payments.StarGiftAuctionAcquiredGifts`](../../type/payments.StarGiftAuctionAcquiredGifts/README.md)

## Related

[`payments.starGiftActiveAuctions`](../../constructor/payments.starGiftActiveAuctions/README.md) , [`payments.starGiftAuctionState`](../../constructor/payments.starGiftAuctionState/README.md) , [`payments.starGiftActiveAuctionsNotModified`](../../constructor/payments.starGiftActiveAuctionsNotModified/README.md) , [`payments.starGifts`](../../constructor/payments.starGifts/README.md) , [`payments.resaleStarGifts`](../../constructor/payments.resaleStarGifts/README.md) , [`payments.savedStarGifts`](../../constructor/payments.savedStarGifts/README.md) , [`payments.starGiftCollections`](../../constructor/payments.starGiftCollections/README.md) , [`payments.uniqueStarGift`](../../constructor/payments.uniqueStarGift/README.md)

## Layer history

* [Layer 218](../../layer/218/README.md) : Added
