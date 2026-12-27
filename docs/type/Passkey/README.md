[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / Passkey

# Passkey

Human-readable info about a passkey associated to an account, returned when creating a passkey or listing passkeys

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/Passkey/](https://tl.liveproto.dev/type/Passkey/)
* Telegram docs : [core.telegram.org/type/Passkey](https://core.telegram.org/type/Passkey)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`passkey`](../../constructor/passkey/README.md) | `#98613ebf` | Human-readable info about a passkey associated to an account, returned when creating a passkey or listing passkeys |

## Signature

```tl
passkey#98613ebf flags:# id:string name:string date:int software_emoji_id:flags.0?long last_usage_date:flags.1?int = Passkey;
```

## Used by

### Returned by 1

[`account.registerPasskey`](../../method/account.registerPasskey/README.md)

### Contained in 1

[`account.passkeys`](../../constructor/account.passkeys/README.md)

## Layer history

* [Layer 219](../../layer/219/README.md) : Added
