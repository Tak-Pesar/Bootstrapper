[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starsGiftOption

# starsGiftOption

Telegram Stars gift option

```tl
starsGiftOption#5e0589f1 flags:# extended:flags.1?true stars:long store_product:flags.0?string currency:string amount:long = StarsGiftOption;
```

* ID : `#5e0589f1`
* Schema : API , Layer 233
* Added : [Layer 185](../../layer/185/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starsGiftOption/](https://tl.liveproto.dev/constructor/starsGiftOption/)
* Telegram docs : [core.telegram.org/constructor/starsGiftOption](https://core.telegram.org/constructor/starsGiftOption)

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

[`StarsGiftOption`](../../type/StarsGiftOption/README.md)

## Related

[`starGift`](../../constructor/starGift/README.md) , [`savedStarGift`](../../constructor/savedStarGift/README.md) , [`starGiftBackground`](../../constructor/starGiftBackground/README.md) , [`starGiftCollection`](../../constructor/starGiftCollection/README.md) , [`starGiftUnique`](../../constructor/starGiftUnique/README.md) , [`starsGiveawayOption`](../../constructor/starsGiveawayOption/README.md) , [`starsTopupOption`](../../constructor/starsTopupOption/README.md) , [`inputInvoiceStarGift`](../../constructor/inputInvoiceStarGift/README.md)

## Layer history

* [Layer 185](../../layer/185/README.md) : Added
