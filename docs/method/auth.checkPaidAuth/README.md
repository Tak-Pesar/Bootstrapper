[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / checkPaidAuth

# auth.checkPaidAuth

Checks the status of a login payment

```tl
auth.checkPaidAuth#56e59f9c phone_number:string phone_code_hash:string form_id:long = auth.SentCode;
```

* ID : `#56e59f9c`
* Schema : API , Layer 233
* Added : [Layer 215](../../layer/215/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.checkPaidAuth/](https://tl.liveproto.dev/method/auth.checkPaidAuth/)
* Telegram docs : [core.telegram.org/method/auth.checkPaidAuth](https://core.telegram.org/method/auth.checkPaidAuth)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `phone_number` | `string` | Required | Phone number |
| `phone_code_hash` | `string` | Required | The phone code hash obtained from [auth.sendCode](../../method/auth.sendCode/README.md) |
| `form_id` | `long` | Required | The payment form ID passed to [payments.sendPaymentForm](../../method/payments.sendPaymentForm/README.md) |

## Result

[`auth.SentCode`](../../type/auth.SentCode/README.md)

Constructors that can be returned : [`auth.sentCode`](../../constructor/auth.sentCode/README.md) , [`auth.sentCodeSuccess`](../../constructor/auth.sentCodeSuccess/README.md) , [`auth.sentCodePaymentRequired`](../../constructor/auth.sentCodePaymentRequired/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PHONE_NUMBER_INVALID` | The phone number is invalid |

## Related

[`auth.bindTempAuthKey`](../../method/auth.bindTempAuthKey/README.md) , [`auth.dropTempAuthKeys`](../../method/auth.dropTempAuthKeys/README.md)

## Layer history

* [Layer 215](../../layer/215/README.md) : Added
