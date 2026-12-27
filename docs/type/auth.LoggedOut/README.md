[Overview](../../README.md) / [Types](../../types.md) / [auth](../../types.md#auth) / LoggedOut

# auth.LoggedOut

Future auth token to be used on subsequent authorizations

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/auth.LoggedOut/](https://tl.liveproto.dev/type/auth.LoggedOut/)
* Telegram docs : [core.telegram.org/type/auth.LoggedOut](https://core.telegram.org/type/auth.LoggedOut)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`auth.loggedOut`](../../constructor/auth.loggedOut/README.md) | `#c3a2835f` | Future auth token to be used on subsequent authorizations |

## Signature

```tl
auth.loggedOut#c3a2835f flags:# future_auth_token:flags.0?bytes = auth.LoggedOut;
```

## Used by

### Returned by 1

[`auth.logOut`](../../method/auth.logOut/README.md)

## Layer history

* [Layer 135](../../layer/135/README.md) : Added
