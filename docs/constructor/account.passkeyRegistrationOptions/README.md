[Overview](../../README.md) / [Constructors](../../constructors.md) / [account](../../constructors.md#account) / passkeyRegistrationOptions

# account.passkeyRegistrationOptions

Passkey registration options, see here for more info on the full flow

```tl
account.passkeyRegistrationOptions#e16b5ce1 options:DataJSON = account.PasskeyRegistrationOptions;
```

* ID : `#e16b5ce1`
* Schema : API , Layer 233
* Added : [Layer 219](../../layer/219/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/account.passkeyRegistrationOptions/](https://tl.liveproto.dev/constructor/account.passkeyRegistrationOptions/)
* Telegram docs : [core.telegram.org/constructor/account.passkeyRegistrationOptions](https://core.telegram.org/constructor/account.passkeyRegistrationOptions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `options` | [`DataJSON`](../../type/DataJSON/README.md) | Required | JSON-encoded object whose publicKey field contains a PublicKeyCredentialCreationOptions object |

## Type

[`account.PasskeyRegistrationOptions`](../../type/account.PasskeyRegistrationOptions/README.md)

## Related

[`account.passkeys`](../../constructor/account.passkeys/README.md)

## Layer history

* [Layer 219](../../layer/219/README.md) : Added
