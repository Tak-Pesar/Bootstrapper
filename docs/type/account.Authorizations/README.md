[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / Authorizations

# account.Authorizations

Logged-in sessions

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.Authorizations/](https://tl.liveproto.dev/type/account.Authorizations/)
* Telegram docs : [core.telegram.org/type/account.Authorizations](https://core.telegram.org/type/account.Authorizations)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.authorizations`](../../constructor/account.authorizations/README.md) | `#4bff8ea0` | Logged-in sessions |

## Signature

```tl
account.authorizations#4bff8ea0 authorization_ttl_days:int authorizations:Vector<Authorization> = account.Authorizations;
```

## Used by

### Returned by 1

[`account.getAuthorizations`](../../method/account.getAuthorizations/README.md)

## Layer history

* [Layer 26](../../layer/26/README.md) : Added
