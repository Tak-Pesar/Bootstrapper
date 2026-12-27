[Overview](../../README.md) / [Constructors](../../constructors.md) / [fragment](../../constructors.md#fragment) / collectibleInfo

# fragment.collectibleInfo

Info about a fragment collectible

```tl
fragment.collectibleInfo#6ebdff91 purchase_date:int currency:string amount:long crypto_currency:string crypto_amount:long url:string = fragment.CollectibleInfo;
```

* ID : `#6ebdff91`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/fragment.collectibleInfo/](https://tl.liveproto.dev/constructor/fragment.collectibleInfo/)
* Telegram docs : [core.telegram.org/constructor/fragment.collectibleInfo](https://core.telegram.org/constructor/fragment.collectibleInfo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `purchase_date` | `int` | Required | Purchase date (unixtime) |
| `currency` | `string` | Required | Three-letter ISO 4217 currency code for amount |
| `amount` | `long` | Required | Total price in the smallest units of the currency (integer, not float/double). For example, for a price of US$ 1.45 pass amount = 145. See the exp parameter in currencies.json, it shows the number of digits past the decimal point for each currency (2 for the majority of currencies) |
| `crypto_currency` | `string` | Required | Cryptocurrency name |
| `crypto_amount` | `long` | Required | Price, in the smallest units of the cryptocurrency |
| `url` | `string` | Required | Fragment URL with more info about the collectible |

## Type

[`fragment.CollectibleInfo`](../../type/fragment.CollectibleInfo/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
