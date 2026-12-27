[Overview](../../README.md) / [Methods](../../methods.md) / [auth](../../methods.md#auth) / resetLoginEmail

# auth.resetLoginEmail

Reset the login email

```tl
auth.resetLoginEmail#7e960193 phone_number:string phone_code_hash:string = auth.SentCode;
```

* ID : `#7e960193`
* Schema : API , Layer 233
* Added : [Layer 156](../../layer/156/README.md)
* LiveProto TL : [tl.liveproto.dev/method/auth.resetLoginEmail/](https://tl.liveproto.dev/method/auth.resetLoginEmail/)
* Telegram docs : [core.telegram.org/method/auth.resetLoginEmail](https://core.telegram.org/method/auth.resetLoginEmail)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `phone_number` | `string` | Required | Phone number of the account |
| `phone_code_hash` | `string` | Required | Phone code hash, obtained as described in the documentation |

## Result

[`auth.SentCode`](../../type/auth.SentCode/README.md)

Constructors that can be returned : [`auth.sentCode`](../../constructor/auth.sentCode/README.md) , [`auth.sentCodeSuccess`](../../constructor/auth.sentCodeSuccess/README.md) , [`auth.sentCodePaymentRequired`](../../constructor/auth.sentCodePaymentRequired/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `EMAIL_INSTALL_MISSING` | Attempting to send a code to the recovery email, but no email is configured |
| 400 | `PHONE_NUMBER_INVALID` | The phone number is invalid |
| 400 | `TASK_ALREADY_EXISTS` | An email reset was already requested |

## Related

[`auth.acceptLoginToken`](../../method/auth.acceptLoginToken/README.md) , [`auth.exportLoginToken`](../../method/auth.exportLoginToken/README.md) , [`auth.finishPasskeyLogin`](../../method/auth.finishPasskeyLogin/README.md) , [`auth.importLoginToken`](../../method/auth.importLoginToken/README.md) , [`auth.initPasskeyLogin`](../../method/auth.initPasskeyLogin/README.md) , [`auth.finishFirebasePnvLogin`](../../method/auth.finishFirebasePnvLogin/README.md) , [`auth.initFirebasePnvLogin`](../../method/auth.initFirebasePnvLogin/README.md)

## Layer history

* [Layer 156](../../layer/156/README.md) : Added
