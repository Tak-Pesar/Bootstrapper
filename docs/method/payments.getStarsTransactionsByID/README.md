[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getStarsTransactionsByID

# payments.getStarsTransactionsByID

Obtain info about Telegram Star transactions using specific transaction IDs

```tl
payments.getStarsTransactionsByID#2dca16b8 flags:# ton:flags.0?true peer:InputPeer id:Vector<InputStarsTransaction> = payments.StarsStatus;
```

* ID : `#2dca16b8`
* Schema : API , Layer 233
* Added : [Layer 183](../../layer/183/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getStarsTransactionsByID/](https://tl.liveproto.dev/method/payments.getStarsTransactionsByID/)
* Telegram docs : [core.telegram.org/method/payments.getStarsTransactionsByID](https://core.telegram.org/method/payments.getStarsTransactionsByID)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `ton` | `true` | Flag `flags.0` | If set, returns channel/bot ad revenue transactions in nanograms |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Channel or bot |
| `id` | `Vector<`[`InputStarsTransaction`](../../type/InputStarsTransaction/README.md)`>` | Required | Transaction IDs |

## Result

[`payments.StarsStatus`](../../type/payments.StarsStatus/README.md)

Constructors that can be returned : [`payments.starsStatus`](../../constructor/payments.starsStatus/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `TRANSACTION_ID_INVALID` | The specified transaction ID is invalid |

## Related

[`payments.getStarsTransactions`](../../method/payments.getStarsTransactions/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getStarsStatus`](../../method/payments.getStarsStatus/README.md) , [`payments.getStarsSubscriptions`](../../method/payments.getStarsSubscriptions/README.md) , [`payments.getCraftStarGifts`](../../method/payments.getCraftStarGifts/README.md) , [`payments.getResaleStarGifts`](../../method/payments.getResaleStarGifts/README.md) , [`payments.getSavedStarGift`](../../method/payments.getSavedStarGift/README.md) , [`payments.getSavedStarGifts`](../../method/payments.getSavedStarGifts/README.md)

## Layer history

* [Layer 206](../../layer/206/README.md) : Changed
* [Layer 183](../../layer/183/README.md) : Added
