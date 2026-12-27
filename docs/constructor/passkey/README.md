[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / passkey

# passkey

Human-readable info about a passkey associated to an account, returned when creating a passkey or listing passkeys

```tl
passkey#98613ebf flags:# id:string name:string date:int software_emoji_id:flags.0?long last_usage_date:flags.1?int = Passkey;
```

* ID : `#98613ebf`
* Schema : API , Layer 233
* Added : [Layer 219](../../layer/219/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/passkey/](https://tl.liveproto.dev/constructor/passkey/)
* Telegram docs : [core.telegram.org/constructor/passkey](https://core.telegram.org/constructor/passkey)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `id` | `string` | Required | Unique passkey ID, usable for example in [account.deletePasskey](../../method/account.deletePasskey/README.md) |
| `name` | `string` | Required | Human-readable passkey name |
| `date` | `int` | Required | Creation date of the passkey |
| `software_emoji_id` | `long` | Optional `flags.0` | ID of the custom emoji used as icon for the software or password manager that created the passkey |
| `last_usage_date` | `int` | Optional `flags.1` | Date when the passkey was last used to log in |

## Type

[`Passkey`](../../type/Passkey/README.md)

## Related

[`inputPasskeyResponseLogin`](../../constructor/inputPasskeyResponseLogin/README.md) , [`inputPasskeyResponseRegister`](../../constructor/inputPasskeyResponseRegister/README.md) , [`inputPasskeyCredentialPublicKey`](../../constructor/inputPasskeyCredentialPublicKey/README.md)

## Layer history

* [Layer 219](../../layer/219/README.md) : Added
