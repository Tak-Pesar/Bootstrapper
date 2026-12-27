[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / labeledPrice

# labeledPrice

This object represents a portion of the price for goods or services

```tl
labeledPrice#cb296bf8 label:string amount:long = LabeledPrice;
```

* ID : `#cb296bf8`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/labeledPrice/](https://tl.liveproto.dev/constructor/labeledPrice/)
* Telegram docs : [core.telegram.org/constructor/labeledPrice](https://core.telegram.org/constructor/labeledPrice)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `label` | `string` | Required | Portion label |
| `amount` | `long` | Required | Price of the product in the smallest units of the currency (integer, not float/double). For example, for a price of US$ 1.45 pass amount = 145. See the exp parameter in currencies.json, it shows the number of digits past the decimal point for each currency (2 for the majority of currencies) |

## Type

[`LabeledPrice`](../../type/LabeledPrice/README.md)

## Related

[`starGiftUpgradePrice`](../../constructor/starGiftUpgradePrice/README.md) , [`messageActionPaidMessagesPrice`](../../constructor/messageActionPaidMessagesPrice/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
