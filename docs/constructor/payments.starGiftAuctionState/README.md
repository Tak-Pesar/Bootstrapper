[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / starGiftAuctionState

# payments.starGiftAuctionState

Describes a collectible gift auction

```tl
payments.starGiftAuctionState#6b39f4ec gift:StarGift state:StarGiftAuctionState user_state:StarGiftAuctionUserState timeout:int users:Vector<User> chats:Vector<Chat> = payments.StarGiftAuctionState;
```

* ID : `#6b39f4ec`
* Schema : API , Layer 233
* Added : [Layer 218](../../layer/218/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.starGiftAuctionState/](https://tl.liveproto.dev/constructor/payments.starGiftAuctionState/)
* Telegram docs : [core.telegram.org/constructor/payments.starGiftAuctionState](https://core.telegram.org/constructor/payments.starGiftAuctionState)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `gift` | [`StarGift`](../../type/StarGift/README.md) | Required | The gift currently being distributed in the auction |
| `state` | [`StarGiftAuctionState`](../../type/StarGiftAuctionState/README.md) | Required | Auction state |
| `user_state` | [`StarGiftAuctionUserState`](../../type/StarGiftAuctionUserState/README.md) | Required | Auction state related to the current user (i.e. info about placed bids, won gifts, and so on) |
| `timeout` | `int` | Required | Re-invoke the [payments.getStarGiftAuctionState](../../method/payments.getStarGiftAuctionState/README.md) method after timeout seconds to keep receiving auction updates, see here for more info on the full flow |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Mentioned users |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |

## Type

[`payments.StarGiftAuctionState`](../../type/payments.StarGiftAuctionState/README.md)

## Related

[`payments.starGiftActiveAuctions`](../../constructor/payments.starGiftActiveAuctions/README.md) , [`payments.starGiftAuctionAcquiredGifts`](../../constructor/payments.starGiftAuctionAcquiredGifts/README.md) , [`payments.starGiftActiveAuctionsNotModified`](../../constructor/payments.starGiftActiveAuctionsNotModified/README.md) , [`payments.starGifts`](../../constructor/payments.starGifts/README.md) , [`payments.resaleStarGifts`](../../constructor/payments.resaleStarGifts/README.md) , [`payments.savedStarGifts`](../../constructor/payments.savedStarGifts/README.md) , [`payments.starGiftCollections`](../../constructor/payments.starGiftCollections/README.md) , [`payments.uniqueStarGift`](../../constructor/payments.uniqueStarGift/README.md)

## Layer history

* [Layer 220](../../layer/220/README.md) : Changed
* [Layer 218](../../layer/218/README.md) : Added
