[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / sendPaymentForm

# payments.sendPaymentForm

Send compiled payment form

```tl
payments.sendPaymentForm#2d03522f flags:# form_id:long invoice:InputInvoice requested_info_id:flags.0?string shipping_option_id:flags.1?string credentials:InputPaymentCredentials tip_amount:flags.2?long = payments.PaymentResult;
```

* ID : `#2d03522f`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.sendPaymentForm/](https://tl.liveproto.dev/method/payments.sendPaymentForm/)
* Telegram docs : [core.telegram.org/method/payments.sendPaymentForm](https://core.telegram.org/method/payments.sendPaymentForm)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `form_id` | `long` | Required | Form ID |
| `invoice` | [`InputInvoice`](../../type/InputInvoice/README.md) | Required | Invoice |
| `requested_info_id` | `string` | Optional `flags.0` | ID of saved and validated order info |
| `shipping_option_id` | `string` | Optional `flags.1` | Chosen shipping option ID |
| `credentials` | [`InputPaymentCredentials`](../../type/InputPaymentCredentials/README.md) | Required | Payment credentials |
| `tip_amount` | `long` | Optional `flags.2` | Tip, in the smallest units of the currency (integer, not float/double). For example, for a price of US$ 1.45 pass amount = 145. See the exp parameter in currencies.json, it shows the number of digits past the decimal point for each currency (2 for the majority of currencies) |

## Result

[`payments.PaymentResult`](../../type/payments.PaymentResult/README.md)

Constructors that can be returned : [`payments.paymentResult`](../../constructor/payments.paymentResult/README.md) , [`payments.paymentVerificationNeeded`](../../constructor/payments.paymentVerificationNeeded/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `FORM_UNSUPPORTED` | Please update your client |
| 400 | `INVOICE_INVALID` | The specified invoice is invalid |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `PAYMENT_CREDENTIALS_INVALID` | The specified payment credentials are invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `TMP_PASSWORD_INVALID` | The passed tmp\_password is invalid |

## Related

[`payments.getPaymentForm`](../../method/payments.getPaymentForm/README.md) , [`payments.sendStarsForm`](../../method/payments.sendStarsForm/README.md) , [`payments.getPaymentReceipt`](../../method/payments.getPaymentReceipt/README.md)

## Layer history

* [Layer 142](../../layer/142/README.md) : Changed
* [Layer 127](../../layer/127/README.md) : Changed
* [Layer 65](../../layer/65/README.md) : Added
