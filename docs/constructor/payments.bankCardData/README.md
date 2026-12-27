[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / bankCardData

# payments.bankCardData

Credit card info, provided by the card's bank(s)

```tl
payments.bankCardData#3e24e573 title:string open_urls:Vector<BankCardOpenUrl> = payments.BankCardData;
```

* ID : `#3e24e573`
* Schema : API , Layer 233
* Added : [Layer 110](../../layer/110/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.bankCardData/](https://tl.liveproto.dev/constructor/payments.bankCardData/)
* Telegram docs : [core.telegram.org/constructor/payments.bankCardData](https://core.telegram.org/constructor/payments.bankCardData)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `title` | `string` | Required | Credit card title |
| `open_urls` | `Vector<`[`BankCardOpenUrl`](../../type/BankCardOpenUrl/README.md)`>` | Required | Info URL(s) provided by the card's bank(s) |

## Type

[`payments.BankCardData`](../../type/payments.BankCardData/README.md)

## Layer history

* [Layer 110](../../layer/110/README.md) : Added
