[Overview](../../README.md) / [Constructors](../../constructors.md) / [auth](../../constructors.md#auth) / authorization

# auth.authorization

Contains user authorization info

```tl
auth.authorization#2ea2c0d4 flags:# setup_password_required:flags.1?true otherwise_relogin_days:flags.1?int tmp_sessions:flags.0?int future_auth_token:flags.2?bytes user:User = auth.Authorization;
```

* ID : `#2ea2c0d4`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/auth.authorization/](https://tl.liveproto.dev/constructor/auth.authorization/)
* Telegram docs : [core.telegram.org/constructor/auth.authorization](https://core.telegram.org/constructor/auth.authorization)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `setup_password_required` | `true` | Flag `flags.1` | Suggests the user to set up a 2-step verification password to be able to log in again |
| `otherwise_relogin_days` | `int` | Optional `flags.1` | If and only if setup\_password\_required is set and the user declines to set a 2-step verification password, they will be able to log into their account via SMS again only after this many days pass |
| `tmp_sessions` | `int` | Optional `flags.0` | Number of parallel sessions the client may open to the main connection of its home DC to increase throughput; if absent or ≤ 1, a single main session must be used |
| `future_auth_token` | `bytes` | Optional `flags.2` | A future auth token |
| `user` | [`User`](../../type/User/README.md) | Required | Info on authorized user |

## Type

[`auth.Authorization`](../../type/auth.Authorization/README.md)

Other constructors of this type : [`auth.authorizationSignUpRequired`](../../constructor/auth.authorizationSignUpRequired/README.md)

## Related

[`auth.exportedAuthorization`](../../constructor/auth.exportedAuthorization/README.md) , [`auth.authorizationSignUpRequired`](../../constructor/auth.authorizationSignUpRequired/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Changed
* [Layer 135](../../layer/135/README.md) : Changed
* [Layer 55](../../layer/55/README.md) : Changed
* [Layer 31](../../layer/31/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
