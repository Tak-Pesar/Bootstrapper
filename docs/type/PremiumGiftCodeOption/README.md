[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PremiumGiftCodeOption

# PremiumGiftCodeOption

Giveaway option

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PremiumGiftCodeOption/](https://tl.liveproto.dev/type/PremiumGiftCodeOption/)
* Telegram docs : [core.telegram.org/type/PremiumGiftCodeOption](https://core.telegram.org/type/PremiumGiftCodeOption)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`premiumGiftCodeOption`](../../constructor/premiumGiftCodeOption/README.md) | `#257e962b` | Contains info about a giveaway/gift option |

## Signature

```tl
premiumGiftCodeOption#257e962b flags:# users:int months:int store_product:flags.0?string store_quantity:flags.1?int currency:string amount:long = PremiumGiftCodeOption;
```

## Used by

### Returned by 1

[`payments.getPremiumGiftCodeOptions`](../../method/payments.getPremiumGiftCodeOptions/README.md)

### Contained in 1

[`inputInvoicePremiumGiftCode`](../../constructor/inputInvoicePremiumGiftCode/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
