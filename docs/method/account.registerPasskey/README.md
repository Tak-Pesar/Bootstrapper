[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / registerPasskey

# account.registerPasskey

Complete passkey registration for the current account, see here for more info on the full flow

```tl
account.registerPasskey#55b41fd6 credential:InputPasskeyCredential = Passkey;
```

* ID : `#55b41fd6`
* Schema : API , Layer 233
* Added : [Layer 219](../../layer/219/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.registerPasskey/](https://tl.liveproto.dev/method/account.registerPasskey/)
* Telegram docs : [core.telegram.org/method/account.registerPasskey](https://core.telegram.org/method/account.registerPasskey)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `credential` | [`InputPasskeyCredential`](../../type/InputPasskeyCredential/README.md) | Required | Registration result |

## Result

[`Passkey`](../../type/Passkey/README.md)

Constructors that can be returned : [`passkey`](../../constructor/passkey/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CREDENTIAL_INVALID` | The specified credential is invalid |
| 400 | `PASSKEY_ORIGIN_MISMATCH` | Third-party clients currently don't support passkeys even when changing the origin |

## Related

[`account.deletePasskey`](../../method/account.deletePasskey/README.md) , [`account.getPasskeys`](../../method/account.getPasskeys/README.md) , [`account.registerDevice`](../../method/account.registerDevice/README.md) , [`account.initPasskeyRegistration`](../../method/account.initPasskeyRegistration/README.md)

## Layer history

* [Layer 219](../../layer/219/README.md) : Added
