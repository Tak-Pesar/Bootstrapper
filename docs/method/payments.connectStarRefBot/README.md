[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / connectStarRefBot

# payments.connectStarRefBot

Join a bot's affiliate program, becoming an affiliate

```tl
payments.connectStarRefBot#7ed5348a peer:InputPeer bot:InputUser = payments.ConnectedStarRefBots;
```

* ID : `#7ed5348a`
* Schema : API , Layer 233
* Added : [Layer 195](../../layer/195/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.connectStarRefBot/](https://tl.liveproto.dev/method/payments.connectStarRefBot/)
* Telegram docs : [core.telegram.org/method/payments.connectStarRefBot](https://core.telegram.org/method/payments.connectStarRefBot)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer that will become the affiliate: star commissions will be transferred to this peer's star balance |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | The bot that offers the affiliate program |

## Result

[`payments.ConnectedStarRefBots`](../../type/payments.ConnectedStarRefBots/README.md)

Constructors that can be returned : [`payments.connectedStarRefBots`](../../constructor/payments.connectedStarRefBots/README.md)

## Related

[`payments.editConnectedStarRefBot`](../../method/payments.editConnectedStarRefBot/README.md) , [`payments.getConnectedStarRefBot`](../../method/payments.getConnectedStarRefBot/README.md) , [`payments.getConnectedStarRefBots`](../../method/payments.getConnectedStarRefBots/README.md) , [`payments.getSuggestedStarRefBots`](../../method/payments.getSuggestedStarRefBots/README.md) , [`payments.botCancelStarsSubscription`](../../method/payments.botCancelStarsSubscription/README.md) , [`payments.changeStarsSubscription`](../../method/payments.changeStarsSubscription/README.md) , [`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md)

## Layer history

* [Layer 195](../../layer/195/README.md) : Added
