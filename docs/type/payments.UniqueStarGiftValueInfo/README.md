[Overview](../../README.md) / [Types](../../types.md) / [payments](../../types.md#payments) / UniqueStarGiftValueInfo

# payments.UniqueStarGiftValueInfo

Information about the value of a collectible gift

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/payments.UniqueStarGiftValueInfo/](https://tl.liveproto.dev/type/payments.UniqueStarGiftValueInfo/)
* Telegram docs : [core.telegram.org/type/payments.UniqueStarGiftValueInfo](https://core.telegram.org/type/payments.UniqueStarGiftValueInfo)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`payments.uniqueStarGiftValueInfo`](../../constructor/payments.uniqueStarGiftValueInfo/README.md) | `#512fe446` | Information about the value of a collectible gift |

## Signature

```tl
payments.uniqueStarGiftValueInfo#512fe446 flags:# last_sale_on_fragment:flags.1?true value_is_average:flags.6?true currency:string value:long initial_sale_date:int initial_sale_stars:long initial_sale_price:long last_sale_date:flags.0?int last_sale_price:flags.0?long floor_price:flags.2?long average_price:flags.3?long listed_count:flags.4?int fragment_listed_count:flags.5?int fragment_listed_url:flags.5?string = payments.UniqueStarGiftValueInfo;
```

## Used by

### Returned by 1

[`payments.getUniqueStarGiftValueInfo`](../../method/payments.getUniqueStarGiftValueInfo/README.md)

## Layer history

* [Layer 212](../../layer/212/README.md) : Added
