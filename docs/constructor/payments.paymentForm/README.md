[Overview](../../README.md) / [Constructors](../../constructors.md) / [payments](../../constructors.md#payments) / paymentForm

# payments.paymentForm

Payment form

```tl
payments.paymentForm#a0058751 flags:# can_save_credentials:flags.2?true password_missing:flags.3?true form_id:long bot_id:long title:string description:string photo:flags.5?WebDocument invoice:Invoice provider_id:long url:string native_provider:flags.4?string native_params:flags.4?DataJSON additional_methods:flags.6?Vector<PaymentFormMethod> saved_info:flags.0?PaymentRequestedInfo saved_credentials:flags.1?Vector<PaymentSavedCredentials> users:Vector<User> = payments.PaymentForm;
```

* ID : `#a0058751`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/payments.paymentForm/](https://tl.liveproto.dev/constructor/payments.paymentForm/)
* Telegram docs : [core.telegram.org/constructor/payments.paymentForm](https://core.telegram.org/constructor/payments.paymentForm)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `can_save_credentials` | `true` | Flag `flags.2` | Whether the user can choose to save credentials |
| `password_missing` | `true` | Flag `flags.3` | Indicates that the user can save payment credentials, but only after setting up a 2FA password (currently the account doesn't have a 2FA password) |
| `form_id` | `long` | Required | Form ID |
| `bot_id` | `long` | Required | Bot ID |
| `title` | `string` | Required | Form title |
| `description` | `string` | Required | Description |
| `photo` | [`WebDocument`](../../type/WebDocument/README.md) | Optional `flags.5` | Product photo |
| `invoice` | [`Invoice`](../../type/Invoice/README.md) | Required | Invoice |
| `provider_id` | `long` | Required | Payment provider ID |
| `url` | `string` | Required | Payment form URL |
| `native_provider` | `string` | Optional `flags.4` | Payment provider name.One of the following:- stripe |
| `native_params` | [`DataJSON`](../../type/DataJSON/README.md) | Optional `flags.4` | Contains information about the payment provider, if available, to support it natively without the need for opening the URL.A JSON object that can contain the following fields:- apple\_pay\_merchant\_id: Apple Pay merchant ID- google\_pay\_public\_key: Google Pay public key- need\_country: True, if the user country must be provided,- need\_zip: True, if the user ZIP/postal code must be provided,- need\_cardholder\_name: True, if the cardholder name must be provided |
| `additional_methods` | `Vector<`[`PaymentFormMethod`](../../type/PaymentFormMethod/README.md)`>` | Optional `flags.6` | Additional payment methods |
| `saved_info` | [`PaymentRequestedInfo`](../../type/PaymentRequestedInfo/README.md) | Optional `flags.0` | Saved server-side order information |
| `saved_credentials` | `Vector<`[`PaymentSavedCredentials`](../../type/PaymentSavedCredentials/README.md)`>` | Optional `flags.1` | Contains information about saved card credentials |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users |

## Type

[`payments.PaymentForm`](../../type/payments.PaymentForm/README.md)

Other constructors of this type : [`payments.paymentFormStars`](../../constructor/payments.paymentFormStars/README.md) , [`payments.paymentFormStarGift`](../../constructor/payments.paymentFormStarGift/README.md)

## Related

[`payments.paymentFormStars`](../../constructor/payments.paymentFormStars/README.md) , [`payments.paymentFormStarGift`](../../constructor/payments.paymentFormStarGift/README.md) , [`payments.paymentReceipt`](../../constructor/payments.paymentReceipt/README.md) , [`payments.paymentResult`](../../constructor/payments.paymentResult/README.md) , [`payments.paymentReceiptStars`](../../constructor/payments.paymentReceiptStars/README.md) , [`payments.paymentVerificationNeeded`](../../constructor/payments.paymentVerificationNeeded/README.md)

## Layer history

* [Layer 144](../../layer/144/README.md) : Changed
* [Layer 143](../../layer/143/README.md) : Changed
* [Layer 142](../../layer/142/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 127](../../layer/127/README.md) : Changed
* [Layer 65](../../layer/65/README.md) : Added
