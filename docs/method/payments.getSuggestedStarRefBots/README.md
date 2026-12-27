[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getSuggestedStarRefBots

# payments.getSuggestedStarRefBots

Obtain a list of suggested mini apps with available affiliate programs

```tl
payments.getSuggestedStarRefBots#d6b48f7 flags:# order_by_revenue:flags.0?true order_by_date:flags.1?true peer:InputPeer offset:string limit:int = payments.SuggestedStarRefBots;
```

* ID : `#0d6b48f7`
* Schema : API , Layer 233
* Added : [Layer 195](../../layer/195/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getSuggestedStarRefBots/](https://tl.liveproto.dev/method/payments.getSuggestedStarRefBots/)
* Telegram docs : [core.telegram.org/method/payments.getSuggestedStarRefBots](https://core.telegram.org/method/payments.getSuggestedStarRefBots)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `order_by_revenue` | `true` | Flag `flags.0` | If set, orders results by the expected revenue |
| `order_by_date` | `true` | Flag `flags.1` | If set, orders results by the creation date of the affiliate program |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer that will become the affiliate: star commissions will be transferred to this peer's star balance |
| `offset` | `string` | Required | Offset for pagination, taken from [payments.suggestedStarRefBots](../../constructor/payments.suggestedStarRefBots/README.md).next\_offset, initially empty |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`payments.SuggestedStarRefBots`](../../type/payments.SuggestedStarRefBots/README.md)

Constructors that can be returned : [`payments.suggestedStarRefBots`](../../constructor/payments.suggestedStarRefBots/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`payments.getConnectedStarRefBot`](../../method/payments.getConnectedStarRefBot/README.md) , [`payments.getConnectedStarRefBots`](../../method/payments.getConnectedStarRefBots/README.md) , [`payments.connectStarRefBot`](../../method/payments.connectStarRefBot/README.md) , [`payments.editConnectedStarRefBot`](../../method/payments.editConnectedStarRefBot/README.md) , [`payments.botCancelStarsSubscription`](../../method/payments.botCancelStarsSubscription/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getStarsStatus`](../../method/payments.getStarsStatus/README.md) , [`payments.getStarsSubscriptions`](../../method/payments.getStarsSubscriptions/README.md)

## Layer history

* [Layer 195](../../layer/195/README.md) : Added
