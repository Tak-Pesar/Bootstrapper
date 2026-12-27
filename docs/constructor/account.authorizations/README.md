[Overview](../../README.md) / [Constructors](../../constructors.md) / [account](../../constructors.md#account) / authorizations

# account.authorizations

Logged-in sessions

```tl
account.authorizations#4bff8ea0 authorization_ttl_days:int authorizations:Vector<Authorization> = account.Authorizations;
```

* ID : `#4bff8ea0`
* Schema : API , Layer 233
* Added : [Layer 27](../../layer/27/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/account.authorizations/](https://tl.liveproto.dev/constructor/account.authorizations/)
* Telegram docs : [core.telegram.org/constructor/account.authorizations](https://core.telegram.org/constructor/account.authorizations)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `authorization_ttl_days` | `int` | Required | Time-to-live of session |
| `authorizations` | `Vector<`[`Authorization`](../../type/Authorization/README.md)`>` | Required | Logged-in sessions |

## Type

[`account.Authorizations`](../../type/account.Authorizations/README.md)

## Related

[`account.authorizationForm`](../../constructor/account.authorizationForm/README.md) , [`account.webAuthorizations`](../../constructor/account.webAuthorizations/README.md)

## Layer history

* [Layer 135](../../layer/135/README.md) : Changed
* [Layer 27](../../layer/27/README.md) : Added
