[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starGiftAuctionRound

# starGiftAuctionRound

Describes one or more collectible gift auction rounds

```tl
starGiftAuctionRound#3aae0528 num:int duration:int = StarGiftAuctionRound;
```

* ID : `#3aae0528`
* Schema : API , Layer 233
* Added : [Layer 220](../../layer/220/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starGiftAuctionRound/](https://tl.liveproto.dev/constructor/starGiftAuctionRound/)
* Telegram docs : [core.telegram.org/constructor/starGiftAuctionRound](https://core.telegram.org/constructor/starGiftAuctionRound)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `num` | `int` | Required | This object describes all rounds starting from num up until next.num-1 inclusively (next is the next [StarGiftAuctionRound](../../type/StarGiftAuctionRound/README.md)) |
| `duration` | `int` | Required | Duration in seconds of the round(s) |

## Type

[`StarGiftAuctionRound`](../../type/StarGiftAuctionRound/README.md)

Other constructors of this type : [`starGiftAuctionRoundExtendable`](../../constructor/starGiftAuctionRoundExtendable/README.md)

## Related

[`starGiftAuctionRoundExtendable`](../../constructor/starGiftAuctionRoundExtendable/README.md) , [`inputStarGiftAuction`](../../constructor/inputStarGiftAuction/README.md) , [`starGiftAuctionState`](../../constructor/starGiftAuctionState/README.md) , [`inputStarGiftAuctionSlug`](../../constructor/inputStarGiftAuctionSlug/README.md) , [`starGiftActiveAuctionState`](../../constructor/starGiftActiveAuctionState/README.md) , [`starGiftAuctionAcquiredGift`](../../constructor/starGiftAuctionAcquiredGift/README.md) , [`starGiftAuctionStateFinished`](../../constructor/starGiftAuctionStateFinished/README.md) , [`starGiftAuctionUserState`](../../constructor/starGiftAuctionUserState/README.md)

## Layer history

* [Layer 220](../../layer/220/README.md) : Added
