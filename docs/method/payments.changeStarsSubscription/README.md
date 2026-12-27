[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / changeStarsSubscription

# payments.changeStarsSubscription

Activate or deactivate a Telegram Star subscription

```tl
payments.changeStarsSubscription#c7770878 flags:# peer:InputPeer subscription_id:string canceled:flags.0?Bool = Bool;
```

* ID : `#c7770878`
* Schema : API , Layer 233
* Added : [Layer 186](../../layer/186/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.changeStarsSubscription/](https://tl.liveproto.dev/method/payments.changeStarsSubscription/)
* Telegram docs : [core.telegram.org/method/payments.changeStarsSubscription](https://core.telegram.org/method/payments.changeStarsSubscription)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Always pass [inputPeerSelf](../../constructor/inputPeerSelf/README.md) |
| `subscription_id` | `string` | Required | ID of the subscription |
| `canceled` | [`Bool`](../../type/Bool/README.md) | Optional `flags.0` | Whether to cancel or reactivate the subscription |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`payments.fulfillStarsSubscription`](../../method/payments.fulfillStarsSubscription/README.md) , [`payments.getStarsSubscriptions`](../../method/payments.getStarsSubscriptions/README.md) , [`payments.botCancelStarsSubscription`](../../method/payments.botCancelStarsSubscription/README.md) , [`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.depositStarGift`](../../method/payments.depositStarGift/README.md) , [`payments.displayStarGift`](../../method/payments.displayStarGift/README.md)

## Layer history

* [Layer 186](../../layer/186/README.md) : Added
