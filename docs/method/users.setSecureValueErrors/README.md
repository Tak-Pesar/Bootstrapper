[Overview](../../README.md) / [Methods](../../methods.md) / [users](../../methods.md#users) / setSecureValueErrors

# users.setSecureValueErrors

Notify the user that the sent passport data contains some errors The user will not be able to re-submit their Passport data to you until the errors are fixed (the contents of the field for which you returned the error must change)

```tl
users.setSecureValueErrors#90c894b5 id:InputUser errors:Vector<SecureValueError> = Bool;
```

* ID : `#90c894b5`
* Schema : API , Layer 233
* Added : [Layer 80](../../layer/80/README.md)
* LiveProto TL : [tl.liveproto.dev/method/users.setSecureValueErrors/](https://tl.liveproto.dev/method/users.setSecureValueErrors/)
* Telegram docs : [core.telegram.org/method/users.setSecureValueErrors](https://core.telegram.org/method/users.setSecureValueErrors)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | [`InputUser`](../../type/InputUser/README.md) | Required | The user |
| `errors` | `Vector<`[`SecureValueError`](../../type/SecureValueError/README.md)`>` | Required | Errors |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `DATA_HASH_SIZE_INVALID` | The size of the specified [secureValueErrorData](../../constructor/secureValueErrorData/README.md).data\_hash is invalid |
| 400 | `HASH_SIZE_INVALID` | The size of the specified [secureValueError](../../constructor/secureValueError/README.md).hash is invalid |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Layer history

* [Layer 80](../../layer/80/README.md) : Added
