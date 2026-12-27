[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / uniqueStarGiftValueInfo

# payments.uniqueStarGiftValueInfo

Information about the value of a collectible gift

```tl
payments.uniqueStarGiftValueInfo#512fe446 flags:# last_sale_on_fragment:flags.1?true value_is_average:flags.6?true currency:string value:long initial_sale_date:int initial_sale_stars:long initial_sale_price:long last_sale_date:flags.0?int last_sale_price:flags.0?long floor_price:flags.2?long average_price:flags.3?long listed_count:flags.4?int fragment_listed_count:flags.5?int fragment_listed_url:flags.5?string = payments.UniqueStarGiftValueInfo;
```

* ID : `#512fe446`
* Schema : API , Layer 233
* Added : [Layer 212](../../layer/212/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.uniqueStarGiftValueInfo/](https://tl.liveproto.dev/constructor/payments.uniqueStarGiftValueInfo/)
* Telegram docs : [core.telegram.org/constructor/payments.uniqueStarGiftValueInfo](https://core.telegram.org/constructor/payments.uniqueStarGiftValueInfo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `last_sale_on_fragment` | `true` | Flag `flags.1` | If set, the last sale was completed on Fragment |
| `value_is_average` | `true` | Flag `flags.6` | If set, the value is calculated from the average value of sold gifts of the same type. Otherwise, it is based on the sale price of the gift |
| `currency` | `string` | Required | Three-letter ISO 4217 currency code (a localized fiat currency used to represent prices and price estimations in this constructor) |
| `value` | `long` | Required | Estimated value of the gift, in the smallest unit of the currency specified in currency |
| `initial_sale_date` | `int` | Required | Initial purchase date of the gift |
| `initial_sale_stars` | `long` | Required | Initial purchase price in Stars |
| `initial_sale_price` | `long` | Required | Initial purchase price in the smallest unit of the currency specified in currency (automatically converted from initial\_sale\_stars) |
| `last_sale_date` | `int` | Optional `flags.0` | Last resale date of the gift |
| `last_sale_price` | `long` | Optional `flags.0` | Last resale price, in the smallest unit of the currency specified in currency |
| `floor_price` | `long` | Optional `flags.2` | The current minimum price of collectible gifts of the same type, in the smallest unit of the currency specified in currency |
| `average_price` | `long` | Optional `flags.3` | The current average sale price of collectible gifts of the same type, in the smallest unit of the currency specified in currency |
| `listed_count` | `int` | Optional `flags.4` | Number of gifts of the same type currently being resold on Telegram |
| `fragment_listed_count` | `int` | Optional `flags.5` | Number of gifts of the same type currently being resold on fragment |
| `fragment_listed_url` | `string` | Optional `flags.5` | Fragment link to the listing of gifts of the same type currently being resold on fragment |

## Type

[`payments.UniqueStarGiftValueInfo`](../../type/payments.UniqueStarGiftValueInfo/README.md)

## Related

[`payments.uniqueStarGift`](../../constructor/payments.uniqueStarGift/README.md) , [`payments.starGifts`](../../constructor/payments.starGifts/README.md) , [`payments.resaleStarGifts`](../../constructor/payments.resaleStarGifts/README.md) , [`payments.savedStarGifts`](../../constructor/payments.savedStarGifts/README.md) , [`payments.starGiftCollections`](../../constructor/payments.starGiftCollections/README.md) , [`payments.paymentFormStarGift`](../../constructor/payments.paymentFormStarGift/README.md) , [`payments.starGiftActiveAuctions`](../../constructor/payments.starGiftActiveAuctions/README.md) , [`payments.starGiftAuctionState`](../../constructor/payments.starGiftAuctionState/README.md)

## Layer history

* [Layer 212](../../layer/212/README.md) : Added
