[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starGiftAuctionAcquiredGift

# starGiftAuctionAcquiredGift

Describes a gift that the current user won in an auction

```tl
starGiftAuctionAcquiredGift#42b00348 flags:# name_hidden:flags.0?true peer:Peer date:int bid_amount:long round:int pos:int message:flags.1?TextWithEntities gift_num:flags.2?int = StarGiftAuctionAcquiredGift;
```

* ID : `#42b00348`
* Schema : API , Layer 233
* Added : [Layer 218](../../layer/218/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starGiftAuctionAcquiredGift/](https://tl.liveproto.dev/constructor/starGiftAuctionAcquiredGift/)
* Telegram docs : [core.telegram.org/constructor/starGiftAuctionAcquiredGift](https://core.telegram.org/constructor/starGiftAuctionAcquiredGift)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `name_hidden` | `true` | Flag `flags.0` | If set, your name will be hidden if the destination peer decides to display the gift on their profile (they will still see that you sent the gift) |
| `peer` | [`Peer`](../../type/Peer/README.md) | Required | The peer that received the gift |
| `date` | `int` | Required | When was the gift obtained |
| `bid_amount` | `long` | Required | The amount in Telegram Stars that was bid in order to obtain the gift |
| `round` | `int` | Required | The round number where the gift was obtained |
| `pos` | `int` | Required | The position of the gift in the auction |
| `message` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Optional `flags.1` | Optional message that attached with the gift, passed when making the bid |
| `gift_num` | `int` | Optional `flags.2` | If set, the collectible number of the won gift among all collectibles of the same type. This field is optional because only auction collectibles won before this field was introduced in the API will not have this flag set |

## Type

[`StarGiftAuctionAcquiredGift`](../../type/StarGiftAuctionAcquiredGift/README.md)

## Related

[`inputStarGiftAuction`](../../constructor/inputStarGiftAuction/README.md) , [`starGiftAuctionRound`](../../constructor/starGiftAuctionRound/README.md) , [`starGiftAuctionState`](../../constructor/starGiftAuctionState/README.md) , [`inputStarGiftAuctionSlug`](../../constructor/inputStarGiftAuctionSlug/README.md) , [`starGiftActiveAuctionState`](../../constructor/starGiftActiveAuctionState/README.md) , [`starGiftAuctionRoundExtendable`](../../constructor/starGiftAuctionRoundExtendable/README.md) , [`starGiftAuctionStateFinished`](../../constructor/starGiftAuctionStateFinished/README.md) , [`starGiftAuctionUserState`](../../constructor/starGiftAuctionUserState/README.md)

## Layer history

* [Layer 220](../../layer/220/README.md) : Changed
* [Layer 218](../../layer/218/README.md) : Added
