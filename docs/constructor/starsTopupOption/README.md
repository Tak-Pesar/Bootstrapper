[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starsTopupOption

# starsTopupOption

Telegram Stars topup option

```tl
starsTopupOption#bd915c0 flags:# extended:flags.1?true stars:long store_product:flags.0?string currency:string amount:long = StarsTopupOption;
```

* ID : `#0bd915c0`
* Schema : API , Layer 233
* Added : [Layer 181](../../layer/181/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starsTopupOption/](https://tl.liveproto.dev/constructor/starsTopupOption/)
* Telegram docs : [core.telegram.org/constructor/starsTopupOption](https://core.telegram.org/constructor/starsTopupOption)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `extended` | `true` | Flag `flags.1` | If set, the option must only be shown in the full list of topup options |
| `stars` | `long` | Required | Amount of Telegram stars |
| `store_product` | `string` | Optional `flags.0` | Identifier of the store product associated with the option, official apps only |
| `currency` | `string` | Required | Three-letter ISO 4217 currency code |
| `amount` | `long` | Required | Price of the product in the smallest units of the currency (integer, not float/double). For example, for a price of US$ 1.45 pass amount = 145. See the exp parameter in currencies.json, it shows the number of digits past the decimal point for each currency (2 for the majority of currencies) |

## Type

[`StarsTopupOption`](../../type/StarsTopupOption/README.md)

## Related

[`starsGiftOption`](../../constructor/starsGiftOption/README.md) , [`starsGiveawayOption`](../../constructor/starsGiveawayOption/README.md) , [`starsGiveawayWinnersOption`](../../constructor/starsGiveawayWinnersOption/README.md) , [`inputStorePaymentStarsTopup`](../../constructor/inputStorePaymentStarsTopup/README.md) , [`dcOption`](../../constructor/dcOption/README.md) , [`shippingOption`](../../constructor/shippingOption/README.md) , [`starGift`](../../constructor/starGift/README.md) , [`starsAmount`](../../constructor/starsAmount/README.md)

## Layer history

* [Layer 181](../../layer/181/README.md) : Added
