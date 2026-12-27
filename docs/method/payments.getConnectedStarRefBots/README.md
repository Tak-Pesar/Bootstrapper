[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getConnectedStarRefBots

# payments.getConnectedStarRefBots

Fetch all affiliations we have created for a certain peer

```tl
payments.getConnectedStarRefBots#5869a553 flags:# peer:InputPeer offset_date:flags.2?int offset_link:flags.2?string limit:int = payments.ConnectedStarRefBots;
```

* ID : `#5869a553`
* Schema : API , Layer 233
* Added : [Layer 195](../../layer/195/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getConnectedStarRefBots/](https://tl.liveproto.dev/method/payments.getConnectedStarRefBots/)
* Telegram docs : [core.telegram.org/method/payments.getConnectedStarRefBots](https://core.telegram.org/method/payments.getConnectedStarRefBots)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The affiliated peer |
| `offset_date` | `int` | Optional `flags.2` | If set, returns only results older than the specified unixtime |
| `offset_link` | `string` | Optional `flags.2` | Offset for pagination, taken from the last returned [connectedBotStarRef](../../constructor/connectedBotStarRef/README.md).url (initially empty) |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`payments.ConnectedStarRefBots`](../../type/payments.ConnectedStarRefBots/README.md)

Constructors that can be returned : [`payments.connectedStarRefBots`](../../constructor/payments.connectedStarRefBots/README.md)

## Related

[`payments.getConnectedStarRefBot`](../../method/payments.getConnectedStarRefBot/README.md) , [`payments.editConnectedStarRefBot`](../../method/payments.editConnectedStarRefBot/README.md) , [`payments.getSuggestedStarRefBots`](../../method/payments.getSuggestedStarRefBots/README.md) , [`payments.connectStarRefBot`](../../method/payments.connectStarRefBot/README.md) , [`payments.botCancelStarsSubscription`](../../method/payments.botCancelStarsSubscription/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getStarsStatus`](../../method/payments.getStarsStatus/README.md) , [`payments.getStarsSubscriptions`](../../method/payments.getStarsSubscriptions/README.md)

## Layer history

* [Layer 195](../../layer/195/README.md) : Added
