[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / editConnectedStarRefBot

# payments.editConnectedStarRefBot

Leave a bot's affiliate program

```tl
payments.editConnectedStarRefBot#e4fca4a3 flags:# revoked:flags.0?true peer:InputPeer link:string = payments.ConnectedStarRefBots;
```

* ID : `#e4fca4a3`
* Schema : API , Layer 233
* Added : [Layer 195](../../layer/195/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.editConnectedStarRefBot/](https://tl.liveproto.dev/method/payments.editConnectedStarRefBot/)
* Telegram docs : [core.telegram.org/method/payments.editConnectedStarRefBot](https://core.telegram.org/method/payments.editConnectedStarRefBot)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `revoked` | `true` | Flag `flags.0` | If set, leaves the bot's affiliate program |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer that was affiliated |
| `link` | `string` | Required | The affiliate link to revoke |

## Result

[`payments.ConnectedStarRefBots`](../../type/payments.ConnectedStarRefBots/README.md)

Constructors that can be returned : [`payments.connectedStarRefBots`](../../constructor/payments.connectedStarRefBots/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `STARREF_HASH_REVOKED` | The specified affiliate link was already revoked |

## Related

[`payments.getConnectedStarRefBot`](../../method/payments.getConnectedStarRefBot/README.md) , [`payments.getConnectedStarRefBots`](../../method/payments.getConnectedStarRefBots/README.md) , [`payments.connectStarRefBot`](../../method/payments.connectStarRefBot/README.md) , [`payments.getSuggestedStarRefBots`](../../method/payments.getSuggestedStarRefBots/README.md) , [`payments.botCancelStarsSubscription`](../../method/payments.botCancelStarsSubscription/README.md) , [`payments.changeStarsSubscription`](../../method/payments.changeStarsSubscription/README.md) , [`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md)

## Layer history

* [Layer 195](../../layer/195/README.md) : Added
