[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starGiftActiveAuctionState

# starGiftActiveAuctionState

Contains info about an auction where the user has placed a bid

```tl
starGiftActiveAuctionState#d31bc45d gift:StarGift state:StarGiftAuctionState user_state:StarGiftAuctionUserState = StarGiftActiveAuctionState;
```

* ID : `#d31bc45d`
* Schema : API , Layer 233
* Added : [Layer 218](../../layer/218/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starGiftActiveAuctionState/](https://tl.liveproto.dev/constructor/starGiftActiveAuctionState/)
* Telegram docs : [core.telegram.org/constructor/starGiftActiveAuctionState](https://core.telegram.org/constructor/starGiftActiveAuctionState)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `gift` | [`StarGift`](../../type/StarGift/README.md) | Required | The collectible gift currently being distributed in the auction |
| `state` | [`StarGiftAuctionState`](../../type/StarGiftAuctionState/README.md) | Required | Auction state |
| `user_state` | [`StarGiftAuctionUserState`](../../type/StarGiftAuctionUserState/README.md) | Required | Auction state related to the current user (i.e. info about placed bids, won gifts and so on) |

## Type

[`StarGiftActiveAuctionState`](../../type/StarGiftActiveAuctionState/README.md)

## Related

[`starGiftAuctionState`](../../constructor/starGiftAuctionState/README.md) , [`starGiftAuctionStateFinished`](../../constructor/starGiftAuctionStateFinished/README.md) , [`starGiftAuctionUserState`](../../constructor/starGiftAuctionUserState/README.md) , [`updateStarGiftAuctionState`](../../constructor/updateStarGiftAuctionState/README.md) , [`starGiftAuctionStateNotModified`](../../constructor/starGiftAuctionStateNotModified/README.md) , [`updateStarGiftAuctionUserState`](../../constructor/updateStarGiftAuctionUserState/README.md) , [`inputStarGiftAuction`](../../constructor/inputStarGiftAuction/README.md) , [`starGiftAuctionRound`](../../constructor/starGiftAuctionRound/README.md)

## Layer history

* [Layer 218](../../layer/218/README.md) : Added
