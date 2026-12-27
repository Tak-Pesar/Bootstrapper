[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getStarsTransactions

# payments.getStarsTransactions

Fetch Telegram Stars transactions

```tl
payments.getStarsTransactions#69da4557 flags:# inbound:flags.0?true outbound:flags.1?true ascending:flags.2?true ton:flags.4?true subscription_id:flags.3?string peer:InputPeer offset:string limit:int = payments.StarsStatus;
```

* ID : `#69da4557`
* Schema : API , Layer 233
* Added : [Layer 181](../../layer/181/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getStarsTransactions/](https://tl.liveproto.dev/method/payments.getStarsTransactions/)
* Telegram docs : [core.telegram.org/method/payments.getStarsTransactions](https://core.telegram.org/method/payments.getStarsTransactions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `inbound` | `true` | Flag `flags.0` | If set, fetches only incoming transactions |
| `outbound` | `true` | Flag `flags.1` | If set, fetches only outgoing transactions |
| `ascending` | `true` | Flag `flags.2` | Return transactions in ascending order by date (instead of descending order by date) |
| `ton` | `true` | Flag `flags.4` | If set, returns the channel/ad revenue transactions in nanograms, instead |
| `subscription_id` | `string` | Optional `flags.3` | If set, fetches only transactions for the specified Telegram Star subscription |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Fetch the transaction history of the peer ([inputPeerSelf](../../constructor/inputPeerSelf/README.md) or a bot we own) |
| `offset` | `string` | Required | Offset for pagination, obtained from the returned next\_offset, initially an empty string |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`payments.StarsStatus`](../../type/payments.StarsStatus/README.md)

Constructors that can be returned : [`payments.starsStatus`](../../constructor/payments.starsStatus/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `SUBSCRIPTION_ID_INVALID` | The specified subscription\_id is invalid |

## Related

[`payments.getStarsTransactionsByID`](../../method/payments.getStarsTransactionsByID/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getStarsStatus`](../../method/payments.getStarsStatus/README.md) , [`payments.getStarsSubscriptions`](../../method/payments.getStarsSubscriptions/README.md) , [`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md) , [`payments.getResaleStarGifts`](../../method/payments.getResaleStarGifts/README.md) , [`payments.getSavedStarGift`](../../method/payments.getSavedStarGift/README.md) , [`payments.getSavedStarGifts`](../../method/payments.getSavedStarGifts/README.md)

## Layer history

* [Layer 206](../../layer/206/README.md) : Changed
* [Layer 186](../../layer/186/README.md) : Changed
* [Layer 182](../../layer/182/README.md) : Changed
* [Layer 181](../../layer/181/README.md) : Added
