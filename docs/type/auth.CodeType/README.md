[Overview](../../README.md) / [Types](../../types.md) / [auth](../../types.md#auth) / CodeType

# auth.CodeType

Type of verification code that will be sent next if you call the resendCode method

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/auth.CodeType/](https://tl.liveproto.dev/type/auth.CodeType/)
* Telegram docs : [core.telegram.org/type/auth.CodeType](https://core.telegram.org/type/auth.CodeType)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`auth.codeTypeSms`](../../constructor/auth.codeTypeSms/README.md) | `#72a3158c` | The next time, the authentication code will be delivered via an immediately canceled incoming call |
| [`auth.codeTypeCall`](../../constructor/auth.codeTypeCall/README.md) | `#741cd3e3` | The next time, the authentication code is to be delivered via an outgoing phone call |
| [`auth.codeTypeFlashCall`](../../constructor/auth.codeTypeFlashCall/README.md) | `#226ccefb` | The next time, the authentication code will be delivered via an immediately canceled incoming call |
| [`auth.codeTypeMissedCall`](../../constructor/auth.codeTypeMissedCall/README.md) | `#d61ad6ee` | The next time, the authentication code will be delivered via an immediately canceled incoming call, handled manually by the user |
| [`auth.codeTypeFragmentSms`](../../constructor/auth.codeTypeFragmentSms/README.md) | `#06ed998c` | The next time, the authentication code will be delivered via fragment.com |

## Signature

```tl
auth.codeTypeSms#72a3158c = auth.CodeType;
auth.codeTypeCall#741cd3e3 = auth.CodeType;
auth.codeTypeFlashCall#226ccefb = auth.CodeType;
auth.codeTypeMissedCall#d61ad6ee = auth.CodeType;
auth.codeTypeFragmentSms#6ed998c = auth.CodeType;
```

## Used by

### Contained in 1

[`auth.sentCode`](../../constructor/auth.sentCode/README.md)

## Layer history

* [Layer 50](../../layer/50/README.md) : Added
