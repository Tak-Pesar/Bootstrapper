[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starGiftAuctionRoundExtendable

# starGiftAuctionRoundExtendable

Describes one or more extendable collectible gift auction rounds

```tl
starGiftAuctionRoundExtendable#aa021e5 num:int duration:int extend_top:int extend_window:int = StarGiftAuctionRound;
```

* ID : `#0aa021e5`
* Schema : API , Layer 233
* Added : [Layer 220](../../layer/220/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starGiftAuctionRoundExtendable/](https://tl.liveproto.dev/constructor/starGiftAuctionRoundExtendable/)
* Telegram docs : [core.telegram.org/constructor/starGiftAuctionRoundExtendable](https://core.telegram.org/constructor/starGiftAuctionRoundExtendable)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `num` | `int` | Required | This object describes all rounds starting from num up until next.num-1 inclusively (next is the next [StarGiftAuctionRound](../../type/StarGiftAuctionRound/README.md)) |
| `duration` | `int` | Required | Duration in seconds of the round(s) |
| `extend_top` | `int` | Required | The round(s) will be extended by extend\_window if a bid changes the composition/order of the top extend\_top bidders |
| `extend_window` | `int` | Required | The round(s) will be extended by this many seconds if a bid changes the composition/order of the top extend\_top bidders |

## Type

[`StarGiftAuctionRound`](../../type/StarGiftAuctionRound/README.md)

Other constructors of this type : [`starGiftAuctionRound`](../../constructor/starGiftAuctionRound/README.md)

## Related

[`starGiftAuctionRound`](../../constructor/starGiftAuctionRound/README.md) , [`inputStarGiftAuction`](../../constructor/inputStarGiftAuction/README.md) , [`starGiftAuctionState`](../../constructor/starGiftAuctionState/README.md) , [`inputStarGiftAuctionSlug`](../../constructor/inputStarGiftAuctionSlug/README.md) , [`starGiftActiveAuctionState`](../../constructor/starGiftActiveAuctionState/README.md) , [`starGiftAuctionAcquiredGift`](../../constructor/starGiftAuctionAcquiredGift/README.md) , [`starGiftAuctionStateFinished`](../../constructor/starGiftAuctionStateFinished/README.md) , [`starGiftAuctionUserState`](../../constructor/starGiftAuctionUserState/README.md)

## Layer history

* [Layer 220](../../layer/220/README.md) : Added
