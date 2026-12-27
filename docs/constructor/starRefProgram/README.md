[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starRefProgram

# starRefProgram

Info about an affiliate program offered by a bot

```tl
starRefProgram#dd0c66f2 flags:# bot_id:long commission_permille:int duration_months:flags.0?int end_date:flags.1?int daily_revenue_per_user:flags.2?StarsAmount = StarRefProgram;
```

* ID : `#dd0c66f2`
* Schema : API , Layer 233
* Added : [Layer 195](../../layer/195/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starRefProgram/](https://tl.liveproto.dev/constructor/starRefProgram/)
* Telegram docs : [core.telegram.org/constructor/starRefProgram](https://core.telegram.org/constructor/starRefProgram)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `bot_id` | `long` | Required | ID of the bot that offers the program |
| `commission_permille` | `int` | Required | An affiliate gets a commission of starRefProgram.commission\_permille‰ Telegram Stars for every mini app transaction made by users they refer |
| `duration_months` | `int` | Optional `flags.0` | An affiliate gets a commission for every mini app transaction made by users they refer, for duration\_months months after a referral link is imported, starting the bot for the first time |
| `end_date` | `int` | Optional `flags.1` | Point in time (Unix timestamp) when the affiliate program will be closed (optional, if not set the affiliate program isn't scheduled to be closed) |
| `daily_revenue_per_user` | [`StarsAmount`](../../type/StarsAmount/README.md) | Optional `flags.2` | The amount of daily revenue per user in Telegram Stars of the bot that created the affiliate program. To obtain the approximated revenue per referred user, multiply this value by commission\_permille and divide by 1000 |

## Type

[`StarRefProgram`](../../type/StarRefProgram/README.md)

## Related

[`connectedBotStarRef`](../../constructor/connectedBotStarRef/README.md) , [`starGift`](../../constructor/starGift/README.md) , [`starsAmount`](../../constructor/starsAmount/README.md) , [`starsRating`](../../constructor/starsRating/README.md) , [`starsSubscription`](../../constructor/starsSubscription/README.md) , [`starsTransaction`](../../constructor/starsTransaction/README.md) , [`inputInvoiceStars`](../../constructor/inputInvoiceStars/README.md) , [`inputStarsTransaction`](../../constructor/inputStarsTransaction/README.md)

## Layer history

* [Layer 195](../../layer/195/README.md) : Added
