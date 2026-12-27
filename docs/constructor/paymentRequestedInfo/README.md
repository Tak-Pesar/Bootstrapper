[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / paymentRequestedInfo

# paymentRequestedInfo

Order info provided by the user

```tl
paymentRequestedInfo#909c3f94 flags:# name:flags.0?string phone:flags.1?string email:flags.2?string shipping_address:flags.3?PostAddress = PaymentRequestedInfo;
```

* ID : `#909c3f94`
* Schema : API , Layer 233
* Added : [Layer 64](../../layer/64/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/paymentRequestedInfo/](https://tl.liveproto.dev/constructor/paymentRequestedInfo/)
* Telegram docs : [core.telegram.org/constructor/paymentRequestedInfo](https://core.telegram.org/constructor/paymentRequestedInfo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `name` | `string` | Optional `flags.0` | User's full name |
| `phone` | `string` | Optional `flags.1` | User's phone number |
| `email` | `string` | Optional `flags.2` | User's email address |
| `shipping_address` | [`PostAddress`](../../type/PostAddress/README.md) | Optional `flags.3` | User's shipping address |

## Type

[`PaymentRequestedInfo`](../../type/PaymentRequestedInfo/README.md)

## Related

[`botInfo`](../../constructor/botInfo/README.md) , [`paymentCharge`](../../constructor/paymentCharge/README.md) , [`encryptedChatRequested`](../../constructor/encryptedChatRequested/README.md) , [`inputPaymentCredentials`](../../constructor/inputPaymentCredentials/README.md) , [`onrampProviderInfo`](../../constructor/onrampProviderInfo/README.md) , [`paymentFormMethod`](../../constructor/paymentFormMethod/README.md) , [`phoneCallRequested`](../../constructor/phoneCallRequested/README.md) , [`requestedPeerChannel`](../../constructor/requestedPeerChannel/README.md)

## Layer history

* [Layer 64](../../layer/64/README.md) : Added
