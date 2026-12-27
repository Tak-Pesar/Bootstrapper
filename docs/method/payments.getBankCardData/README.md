[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / getBankCardData

# payments.getBankCardData

Get info about a credit card

```tl
payments.getBankCardData#2e79d779 number:string = payments.BankCardData;
```

* ID : `#2e79d779`
* Schema : API , Layer 233
* Added : [Layer 110](../../layer/110/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.getBankCardData/](https://tl.liveproto.dev/method/payments.getBankCardData/)
* Telegram docs : [core.telegram.org/method/payments.getBankCardData](https://core.telegram.org/method/payments.getBankCardData)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `number` | `string` | Required | Credit card number |

## Result

[`payments.BankCardData`](../../type/payments.BankCardData/README.md)

Constructors that can be returned : [`payments.bankCardData`](../../constructor/payments.bankCardData/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BANK_CARD_NUMBER_INVALID` | The specified card number is invalid |

## Layer history

* [Layer 110](../../layer/110/README.md) : Added
