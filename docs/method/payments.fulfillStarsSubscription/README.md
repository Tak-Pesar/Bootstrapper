[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / fulfillStarsSubscription

# payments.fulfillStarsSubscription

Re-join a private channel associated to an active Telegram Star subscription

```tl
payments.fulfillStarsSubscription#cc5bebb3 peer:InputPeer subscription_id:string = Bool;
```

* ID : `#cc5bebb3`
* Schema : API , Layer 233
* Added : [Layer 186](../../layer/186/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.fulfillStarsSubscription/](https://tl.liveproto.dev/method/payments.fulfillStarsSubscription/)
* Telegram docs : [core.telegram.org/method/payments.fulfillStarsSubscription](https://core.telegram.org/method/payments.fulfillStarsSubscription)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Always pass [inputPeerSelf](../../constructor/inputPeerSelf/README.md) |
| `subscription_id` | `string` | Required | ID of the subscription |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`payments.changeStarsSubscription`](../../method/payments.changeStarsSubscription/README.md) , [`payments.getStarsSubscriptions`](../../method/payments.getStarsSubscriptions/README.md) , [`payments.botCancelStarsSubscription`](../../method/payments.botCancelStarsSubscription/README.md) , [`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.depositStarGift`](../../method/payments.depositStarGift/README.md) , [`payments.displayStarGift`](../../method/payments.displayStarGift/README.md)

## Layer history

* [Layer 186](../../layer/186/README.md) : Added
