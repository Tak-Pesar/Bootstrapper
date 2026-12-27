[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / connectedStarRefBots

# payments.connectedStarRefBots

Active affiliations

```tl
payments.connectedStarRefBots#98d5ea1d count:int connected_bots:Vector<ConnectedBotStarRef> users:Vector<User> = payments.ConnectedStarRefBots;
```

* ID : `#98d5ea1d`
* Schema : API , Layer 233
* Added : [Layer 195](../../layer/195/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.connectedStarRefBots/](https://tl.liveproto.dev/constructor/payments.connectedStarRefBots/)
* Telegram docs : [core.telegram.org/constructor/payments.connectedStarRefBots](https://core.telegram.org/constructor/payments.connectedStarRefBots)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `count` | `int` | Required | Total number of active affiliations |
| `connected_bots` | `Vector<`[`ConnectedBotStarRef`](../../type/ConnectedBotStarRef/README.md)`>` | Required | The affiliations |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Peers mentioned in connected\_bots |

## Type

[`payments.ConnectedStarRefBots`](../../type/payments.ConnectedStarRefBots/README.md)

## Related

[`payments.suggestedStarRefBots`](../../constructor/payments.suggestedStarRefBots/README.md) , [`payments.starGifts`](../../constructor/payments.starGifts/README.md) , [`payments.starsStatus`](../../constructor/payments.starsStatus/README.md) , [`payments.paymentFormStars`](../../constructor/payments.paymentFormStars/README.md) , [`payments.paymentReceiptStars`](../../constructor/payments.paymentReceiptStars/README.md) , [`payments.resaleStarGifts`](../../constructor/payments.resaleStarGifts/README.md) , [`payments.savedStarGifts`](../../constructor/payments.savedStarGifts/README.md) , [`payments.starGiftCollections`](../../constructor/payments.starGiftCollections/README.md)

## Layer history

* [Layer 195](../../layer/195/README.md) : Added
