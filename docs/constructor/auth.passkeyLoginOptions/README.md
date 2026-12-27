[Overview](../../README.md) / [Constructors](../../constructors.md) / [auth](../../constructors.md#auth) / passkeyLoginOptions

# auth.passkeyLoginOptions

Passkey login options, see here for more info on the full flow

```tl
auth.passkeyLoginOptions#e2037789 options:DataJSON = auth.PasskeyLoginOptions;
```

* ID : `#e2037789`
* Schema : API , Layer 233
* Added : [Layer 219](../../layer/219/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/auth.passkeyLoginOptions/](https://tl.liveproto.dev/constructor/auth.passkeyLoginOptions/)
* Telegram docs : [core.telegram.org/constructor/auth.passkeyLoginOptions](https://core.telegram.org/constructor/auth.passkeyLoginOptions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `options` | [`DataJSON`](../../type/DataJSON/README.md) | Required | JSON-encoded object whose publicKey field contains a PublicKeyCredentialRequestOptions object |

## Type

[`auth.PasskeyLoginOptions`](../../type/auth.PasskeyLoginOptions/README.md)

## Related

[`auth.loginToken`](../../constructor/auth.loginToken/README.md) , [`auth.loginTokenSuccess`](../../constructor/auth.loginTokenSuccess/README.md) , [`auth.loginTokenMigrateTo`](../../constructor/auth.loginTokenMigrateTo/README.md)

## Layer history

* [Layer 219](../../layer/219/README.md) : Added
