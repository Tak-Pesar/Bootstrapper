[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getConnectedStarRefBot

# payments.getConnectedStarRefBot

Fetch info about a specific bot affiliation

```tl
payments.getConnectedStarRefBot#b7d998f0 peer:InputPeer bot:InputUser = payments.ConnectedStarRefBots;
```

* ID : `#b7d998f0`
* Schema : API , Layer 233
* Added : [Layer 195](../../layer/195/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getConnectedStarRefBot/](https://tl.liveproto.dev/method/payments.getConnectedStarRefBot/)
* Telegram docs : [core.telegram.org/method/payments.getConnectedStarRefBot](https://core.telegram.org/method/payments.getConnectedStarRefBot)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The affiliated peer |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | The bot that offers the affiliate program |

## Result

[`payments.ConnectedStarRefBots`](../../type/payments.ConnectedStarRefBots/README.md)

Constructors that can be returned : [`payments.connectedStarRefBots`](../../constructor/payments.connectedStarRefBots/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`payments.getConnectedStarRefBots`](../../method/payments.getConnectedStarRefBots/README.md) , [`payments.editConnectedStarRefBot`](../../method/payments.editConnectedStarRefBot/README.md) , [`payments.getSuggestedStarRefBots`](../../method/payments.getSuggestedStarRefBots/README.md) , [`payments.connectStarRefBot`](../../method/payments.connectStarRefBot/README.md) , [`payments.botCancelStarsSubscription`](../../method/payments.botCancelStarsSubscription/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.getStarsStatus`](../../method/payments.getStarsStatus/README.md) , [`payments.getStarsSubscriptions`](../../method/payments.getStarsSubscriptions/README.md)

## Layer history

* [Layer 195](../../layer/195/README.md) : Added
