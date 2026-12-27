[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starsGiveawayOption

# starsGiveawayOption

Contains info about a Telegram Star giveaway option

```tl
starsGiveawayOption#94ce852a flags:# extended:flags.0?true default:flags.1?true stars:long yearly_boosts:int store_product:flags.2?string currency:string amount:long winners:Vector<StarsGiveawayWinnersOption> = StarsGiveawayOption;
```

* ID : `#94ce852a`
* Schema : API , Layer 233
* Added : [Layer 187](../../layer/187/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starsGiveawayOption/](https://tl.liveproto.dev/constructor/starsGiveawayOption/)
* Telegram docs : [core.telegram.org/constructor/starsGiveawayOption](https://core.telegram.org/constructor/starsGiveawayOption)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `extended` | `true` | Flag `flags.0` | If set, this option must only be shown in the full list of giveaway options (i.e. they must be added to the list only when the user clicks on the expand button) |
| `default` | `true` | Flag `flags.1` | If set, this option must be pre-selected by default in the option list |
| `stars` | `long` | Required | The number of Telegram Stars that will be distributed among winners |
| `yearly_boosts` | `int` | Required | Number of times the chat will be boosted for one year if the [inputStorePaymentStarsGiveaway](../../constructor/inputStorePaymentStarsGiveaway/README.md).boost\_peer flag is populated |
| `store_product` | `string` | Optional `flags.2` | Identifier of the store product associated with the option, official apps only |
| `currency` | `string` | Required | Three-letter ISO 4217 currency code |
| `amount` | `long` | Required | Total price in the smallest units of the currency (integer, not float/double). For example, for a price of US$ 1.45 pass amount = 145. See the exp parameter in currencies.json, it shows the number of digits past the decimal point for each currency (2 for the majority of currencies) |
| `winners` | `Vector<`[`StarsGiveawayWinnersOption`](../../type/StarsGiveawayWinnersOption/README.md)`>` | Required | Allowed options for the number of giveaway winners |

## Type

[`StarsGiveawayOption`](../../type/StarsGiveawayOption/README.md)

## Related

[`starsGiveawayWinnersOption`](../../constructor/starsGiveawayWinnersOption/README.md) , [`prepaidStarsGiveaway`](../../constructor/prepaidStarsGiveaway/README.md) , [`starsGiftOption`](../../constructor/starsGiftOption/README.md) , [`starsTopupOption`](../../constructor/starsTopupOption/README.md) , [`inputStorePaymentStarsGiveaway`](../../constructor/inputStorePaymentStarsGiveaway/README.md) , [`dcOption`](../../constructor/dcOption/README.md) , [`prepaidGiveaway`](../../constructor/prepaidGiveaway/README.md) , [`shippingOption`](../../constructor/shippingOption/README.md)

## Layer history

* [Layer 187](../../layer/187/README.md) : Added
