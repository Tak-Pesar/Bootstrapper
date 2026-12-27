[Overview](../../README.md) / [Constructors](../../constructors.md) / [auth](../../constructors.md#auth) / loggedOut

# auth.loggedOut

Future auth token to be used on subsequent authorizations

```tl
auth.loggedOut#c3a2835f flags:# future_auth_token:flags.0?bytes = auth.LoggedOut;
```

* ID : `#c3a2835f`
* Schema : API , Layer 233
* Added : [Layer 135](../../layer/135/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/auth.loggedOut/](https://tl.liveproto.dev/constructor/auth.loggedOut/)
* Telegram docs : [core.telegram.org/constructor/auth.loggedOut](https://core.telegram.org/constructor/auth.loggedOut)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `future_auth_token` | `bytes` | Optional `flags.0` | Future auth token to be used on subsequent authorizations |

## Type

[`auth.LoggedOut`](../../type/auth.LoggedOut/README.md)

## Layer history

* [Layer 135](../../layer/135/README.md) : Added
