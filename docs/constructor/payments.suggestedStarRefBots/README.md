[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / suggestedStarRefBots

# payments.suggestedStarRefBots

A list of suggested mini apps with available affiliate programs

```tl
payments.suggestedStarRefBots#b4d5d859 flags:# count:int suggested_bots:Vector<StarRefProgram> users:Vector<User> next_offset:flags.0?string = payments.SuggestedStarRefBots;
```

* ID : `#b4d5d859`
* Schema : API , Layer 233
* Added : [Layer 195](../../layer/195/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.suggestedStarRefBots/](https://tl.liveproto.dev/constructor/payments.suggestedStarRefBots/)
* Telegram docs : [core.telegram.org/constructor/payments.suggestedStarRefBots](https://core.telegram.org/constructor/payments.suggestedStarRefBots)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `count` | `int` | Required | Total number of results (for pagination) |
| `suggested_bots` | `Vector<`[`StarRefProgram`](../../type/StarRefProgram/README.md)`>` | Required | Suggested affiliate programs (full or partial list to be fetched using pagination) |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Peers mentioned in suggested\_bots |
| `next_offset` | `string` | Optional `flags.0` | Next offset for pagination |

## Type

[`payments.SuggestedStarRefBots`](../../type/payments.SuggestedStarRefBots/README.md)

## Related

[`payments.connectedStarRefBots`](../../constructor/payments.connectedStarRefBots/README.md) , [`payments.starGifts`](../../constructor/payments.starGifts/README.md) , [`payments.starsStatus`](../../constructor/payments.starsStatus/README.md) , [`payments.paymentFormStars`](../../constructor/payments.paymentFormStars/README.md) , [`payments.paymentReceiptStars`](../../constructor/payments.paymentReceiptStars/README.md) , [`payments.resaleStarGifts`](../../constructor/payments.resaleStarGifts/README.md) , [`payments.savedStarGifts`](../../constructor/payments.savedStarGifts/README.md) , [`payments.starGiftCollections`](../../constructor/payments.starGiftCollections/README.md)

## Layer history

* [Layer 195](../../layer/195/README.md) : Added
