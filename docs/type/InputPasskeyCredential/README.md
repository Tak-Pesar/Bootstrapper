[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputPasskeyCredential

# InputPasskeyCredential

Credential used to register a passkey or to log in with one

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputPasskeyCredential/](https://tl.liveproto.dev/type/InputPasskeyCredential/)
* Telegram docs : [core.telegram.org/type/InputPasskeyCredential](https://core.telegram.org/type/InputPasskeyCredential)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputPasskeyCredentialPublicKey`](../../constructor/inputPasskeyCredentialPublicKey/README.md) | `#3c27b78f` | Public-key passkey credential used both for registration and for login, see creating a passkey and logging in with a passkey for the full flows |

## Signature

```tl
inputPasskeyCredentialPublicKey#3c27b78f id:string raw_id:string response:InputPasskeyResponse = InputPasskeyCredential;
```

## Used by

### Accepted by 2

[`account.registerPasskey`](../../method/account.registerPasskey/README.md) , [`auth.finishPasskeyLogin`](../../method/auth.finishPasskeyLogin/README.md)

## Layer history

* [Layer 219](../../layer/219/README.md) : Added
