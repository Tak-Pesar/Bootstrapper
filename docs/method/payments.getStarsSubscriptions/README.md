[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getStarsSubscriptions

# payments.getStarsSubscriptions

Obtain a list of active, expired or cancelled Telegram Star subscriptions

```tl
payments.getStarsSubscriptions#32512c5 flags:# missing_balance:flags.0?true peer:InputPeer offset:string = payments.StarsStatus;
```

* ID : `#032512c5`
* Schema : API , Layer 233
* Added : [Layer 186](../../layer/186/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getStarsSubscriptions/](https://tl.liveproto.dev/method/payments.getStarsSubscriptions/)
* Telegram docs : [core.telegram.org/method/payments.getStarsSubscriptions](https://core.telegram.org/method/payments.getStarsSubscriptions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `missing_balance` | `true` | Flag `flags.0` | Whether to return only subscriptions expired due to an excessively low Telegram Star balance |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Always pass [inputPeerSelf](../../constructor/inputPeerSelf/README.md) |
| `offset` | `string` | Required | Offset for pagination, taken from [payments.starsStatus](../../constructor/payments.starsStatus/README.md).subscriptions\_next\_offset |

## Result

[`payments.StarsStatus`](../../type/payments.StarsStatus/README.md)

Constructors that can be returned : [`payments.starsStatus`](../../constructor/payments.starsStatus/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`payments.changeStarsSubscription`](../../method/payments.changeStarsSubscription/README.md) , [`payments.fulfillStarsSubscription`](../../method/payments.fulfillStarsSubscription/README.md) , [`payments.botCancelStarsSubscription`](../../method/payments.botCancelStarsSubscription/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getStarsStatus`](../../method/payments.getStarsStatus/README.md) , [`payments.getStarsTransactions`](../../method/payments.getStarsTransactions/README.md) , [`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md) , [`payments.getResaleStarGifts`](../../method/payments.getResaleStarGifts/README.md)

## Layer history

* [Layer 186](../../layer/186/README.md) : Added
