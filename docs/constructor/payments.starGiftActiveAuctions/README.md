[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / starGiftActiveAuctions

# payments.starGiftActiveAuctions

Describes all currently active gift auctions where the user has placed a bid

```tl
payments.starGiftActiveAuctions#aef6abbc auctions:Vector<StarGiftActiveAuctionState> users:Vector<User> chats:Vector<Chat> = payments.StarGiftActiveAuctions;
```

* ID : `#aef6abbc`
* Schema : API , Layer 233
* Added : [Layer 218](../../layer/218/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.starGiftActiveAuctions/](https://tl.liveproto.dev/constructor/payments.starGiftActiveAuctions/)
* Telegram docs : [core.telegram.org/constructor/payments.starGiftActiveAuctions](https://core.telegram.org/constructor/payments.starGiftActiveAuctions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `auctions` | `Vector<`[`StarGiftActiveAuctionState`](../../type/StarGiftActiveAuctionState/README.md)`>` | Required | Auctions where the user has placed a bid |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |

## Type

[`payments.StarGiftActiveAuctions`](../../type/payments.StarGiftActiveAuctions/README.md)

Other constructors of this type : [`payments.starGiftActiveAuctionsNotModified`](../../constructor/payments.starGiftActiveAuctionsNotModified/README.md)

## Related

[`payments.starGiftActiveAuctionsNotModified`](../../constructor/payments.starGiftActiveAuctionsNotModified/README.md) , [`payments.starGiftAuctionState`](../../constructor/payments.starGiftAuctionState/README.md) , [`payments.starGiftAuctionAcquiredGifts`](../../constructor/payments.starGiftAuctionAcquiredGifts/README.md) , [`payments.starGifts`](../../constructor/payments.starGifts/README.md) , [`payments.resaleStarGifts`](../../constructor/payments.resaleStarGifts/README.md) , [`payments.savedStarGifts`](../../constructor/payments.savedStarGifts/README.md) , [`payments.starGiftCollections`](../../constructor/payments.starGiftCollections/README.md) , [`payments.uniqueStarGift`](../../constructor/payments.uniqueStarGift/README.md)

## Layer history

* [Layer 220](../../layer/220/README.md) : Changed
* [Layer 218](../../layer/218/README.md) : Added
