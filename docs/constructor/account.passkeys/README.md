[Overview](../../README.md) / [Constructors](../../constructors.md) / [account](../../constructors.md#account) / passkeys

# account.passkeys

List of passkeys associated to the current account

```tl
account.passkeys#f8e0aa1c passkeys:Vector<Passkey> = account.Passkeys;
```

* ID : `#f8e0aa1c`
* Schema : API , Layer 233
* Added : [Layer 219](../../layer/219/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/account.passkeys/](https://tl.liveproto.dev/constructor/account.passkeys/)
* Telegram docs : [core.telegram.org/constructor/account.passkeys](https://core.telegram.org/constructor/account.passkeys)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `passkeys` | `Vector<`[`Passkey`](../../type/Passkey/README.md)`>` | Required | List of passkeys that can be used to log into the current account |

## Type

[`account.Passkeys`](../../type/account.Passkeys/README.md)

## Related

[`account.passkeyRegistrationOptions`](../../constructor/account.passkeyRegistrationOptions/README.md)

## Layer history

* [Layer 219](../../layer/219/README.md) : Added
