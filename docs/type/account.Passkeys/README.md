[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / Passkeys

# account.Passkeys

List of passkeys associated to the current account

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.Passkeys/](https://tl.liveproto.dev/type/account.Passkeys/)
* Telegram docs : [core.telegram.org/type/account.Passkeys](https://core.telegram.org/type/account.Passkeys)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.passkeys`](../../constructor/account.passkeys/README.md) | `#f8e0aa1c` | List of passkeys associated to the current account |

## Signature

```tl
account.passkeys#f8e0aa1c passkeys:Vector<Passkey> = account.Passkeys;
```

## Used by

### Returned by 1

[`account.getPasskeys`](../../method/account.getPasskeys/README.md)

## Layer history

* [Layer 219](../../layer/219/README.md) : Added
