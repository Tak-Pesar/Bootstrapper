[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starGiftAuctionStateFinished

# starGiftAuctionStateFinished

Represents a finished auction

```tl
starGiftAuctionStateFinished#972dabbf flags:# start_date:int end_date:int average_price:long listed_count:flags.0?int fragment_listed_count:flags.1?int fragment_listed_url:flags.1?string = StarGiftAuctionState;
```

* ID : `#972dabbf`
* Schema : API , Layer 233
* Added : [Layer 218](../../layer/218/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starGiftAuctionStateFinished/](https://tl.liveproto.dev/constructor/starGiftAuctionStateFinished/)
* Telegram docs : [core.telegram.org/constructor/starGiftAuctionStateFinished](https://core.telegram.org/constructor/starGiftAuctionStateFinished)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `start_date` | `int` | Required | UNIX timestamp indicating when the auction started |
| `end_date` | `int` | Required | UNIX timestamp indicating when the auction ended |
| `average_price` | `long` | Required | Average price of distributed gifts |
| `listed_count` | `int` | Optional `flags.0` | Number of gifts from the auction currently being resold on Telegram: if set, when the corresponding element is clicked in graphical clients, [payments.getResaleStarGifts](../../method/payments.getResaleStarGifts/README.md) should be invoked with the ID of the gift associated to this auction, see here for more info |
| `fragment_listed_count` | `int` | Optional `flags.1` | Number of gifts from the auction currently being resold on Fragment |
| `fragment_listed_url` | `string` | Optional `flags.1` | Only set if fragment\_listed\_count is set. If set, when the corresponding element is clicked in graphical clients, this URL should be opened |

## Type

[`StarGiftAuctionState`](../../type/StarGiftAuctionState/README.md)

Other constructors of this type : [`starGiftAuctionStateNotModified`](../../constructor/starGiftAuctionStateNotModified/README.md) , [`starGiftAuctionState`](../../constructor/starGiftAuctionState/README.md)

## Related

[`starGiftAuctionState`](../../constructor/starGiftAuctionState/README.md) , [`starGiftActiveAuctionState`](../../constructor/starGiftActiveAuctionState/README.md) , [`starGiftAuctionUserState`](../../constructor/starGiftAuctionUserState/README.md) , [`updateStarGiftAuctionState`](../../constructor/updateStarGiftAuctionState/README.md) , [`starGiftAuctionStateNotModified`](../../constructor/starGiftAuctionStateNotModified/README.md) , [`updateStarGiftAuctionUserState`](../../constructor/updateStarGiftAuctionUserState/README.md) , [`inputStarGiftAuction`](../../constructor/inputStarGiftAuction/README.md) , [`starGiftAuctionRound`](../../constructor/starGiftAuctionRound/README.md)

## Layer history

* [Layer 220](../../layer/220/README.md) : Changed
* [Layer 218](../../layer/218/README.md) : Added
