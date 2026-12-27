[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / shippingOption

# shippingOption

Shipping option

```tl
shippingOption#b6213cdf id:string title:string prices:Vector<LabeledPrice> = ShippingOption;
```

* ID : `#b6213cdf`
* Schema : API , Layer 233
* Added : [Layer 64](../../layer/64/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/shippingOption/](https://tl.liveproto.dev/constructor/shippingOption/)
* Telegram docs : [core.telegram.org/constructor/shippingOption](https://core.telegram.org/constructor/shippingOption)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `string` | Required | Option ID |
| `title` | `string` | Required | Title |
| `prices` | `Vector<`[`LabeledPrice`](../../type/LabeledPrice/README.md)`>` | Required | List of price portions |

## Type

[`ShippingOption`](../../type/ShippingOption/README.md)

## Related

[`dcOption`](../../constructor/dcOption/README.md) , [`messageReportOption`](../../constructor/messageReportOption/README.md) , [`premiumSubscriptionOption`](../../constructor/premiumSubscriptionOption/README.md) , [`starsGiftOption`](../../constructor/starsGiftOption/README.md) , [`starsGiveawayOption`](../../constructor/starsGiveawayOption/README.md) , [`starsTopupOption`](../../constructor/starsTopupOption/README.md) , [`updateDcOptions`](../../constructor/updateDcOptions/README.md) , [`premiumGiftCodeOption`](../../constructor/premiumGiftCodeOption/README.md)

## Layer history

* [Layer 64](../../layer/64/README.md) : Added
