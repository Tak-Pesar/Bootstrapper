[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / CodeSettings

# CodeSettings

Settings for the code type to send

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/CodeSettings/](https://tl.liveproto.dev/type/CodeSettings/)
* Telegram docs : [core.telegram.org/type/CodeSettings](https://core.telegram.org/type/CodeSettings)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`codeSettings`](../../constructor/codeSettings/README.md) | `#ad253d78` | Settings used by telegram servers for sending the confirm code |

## Signature

```tl
codeSettings#ad253d78 flags:# allow_flashcall:flags.0?true current_number:flags.1?true allow_app_hash:flags.4?true allow_missed_call:flags.5?true allow_firebase:flags.7?true unknown_number:flags.9?true logout_tokens:flags.6?Vector<bytes> token:flags.8?string app_sandbox:flags.8?Bool = CodeSettings;
```

## Used by

### Accepted by 4

[`account.sendChangePhoneCode`](../../method/account.sendChangePhoneCode/README.md) , [`account.sendConfirmPhoneCode`](../../method/account.sendConfirmPhoneCode/README.md) , [`account.sendVerifyPhoneCode`](../../method/account.sendVerifyPhoneCode/README.md) , [`auth.sendCode`](../../method/auth.sendCode/README.md)

## Layer history

* [Layer 94](../../layer/94/README.md) : Added
