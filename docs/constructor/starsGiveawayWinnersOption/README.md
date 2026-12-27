[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starsGiveawayWinnersOption

# starsGiveawayWinnersOption

Allowed options for the number of giveaway winners

```tl
starsGiveawayWinnersOption#54236209 flags:# default:flags.0?true users:int per_user_stars:long = StarsGiveawayWinnersOption;
```

* ID : `#54236209`
* Schema : API , Layer 233
* Added : [Layer 187](../../layer/187/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starsGiveawayWinnersOption/](https://tl.liveproto.dev/constructor/starsGiveawayWinnersOption/)
* Telegram docs : [core.telegram.org/constructor/starsGiveawayWinnersOption](https://core.telegram.org/constructor/starsGiveawayWinnersOption)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `default` | `true` | Flag `flags.0` | If set, this option must be pre-selected by default in the option list |
| `users` | `int` | Required | The number of users that will be randomly chosen as winners |
| `per_user_stars` | `long` | Required | The number of Telegram Stars each winner will receive |

## Type

[`StarsGiveawayWinnersOption`](../../type/StarsGiveawayWinnersOption/README.md)

## Related

[`starsGiveawayOption`](../../constructor/starsGiveawayOption/README.md) , [`prepaidStarsGiveaway`](../../constructor/prepaidStarsGiveaway/README.md) , [`starsGiftOption`](../../constructor/starsGiftOption/README.md) , [`starsTopupOption`](../../constructor/starsTopupOption/README.md) , [`inputStorePaymentStarsGiveaway`](../../constructor/inputStorePaymentStarsGiveaway/README.md) , [`dcOption`](../../constructor/dcOption/README.md) , [`prepaidGiveaway`](../../constructor/prepaidGiveaway/README.md) , [`shippingOption`](../../constructor/shippingOption/README.md)

## Layer history

* [Layer 187](../../layer/187/README.md) : Added
