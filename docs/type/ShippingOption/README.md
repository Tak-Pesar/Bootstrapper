[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ShippingOption

# ShippingOption

Shipping options

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ShippingOption/](https://tl.liveproto.dev/type/ShippingOption/)
* Telegram docs : [core.telegram.org/type/ShippingOption](https://core.telegram.org/type/ShippingOption)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`shippingOption`](../../constructor/shippingOption/README.md) | `#b6213cdf` | Shipping option |

## Signature

```tl
shippingOption#b6213cdf id:string title:string prices:Vector<LabeledPrice> = ShippingOption;
```

## Used by

### Accepted by 1

[`messages.setBotShippingResults`](../../method/messages.setBotShippingResults/README.md)

### Contained in 2

[`payments.paymentReceipt`](../../constructor/payments.paymentReceipt/README.md) , [`payments.validatedRequestedInfo`](../../constructor/payments.validatedRequestedInfo/README.md)

## Layer history

* [Layer 64](../../layer/64/README.md) : Added
