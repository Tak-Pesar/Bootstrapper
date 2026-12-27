[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / Authorization

# Authorization

Represents a logged-in session

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/Authorization/](https://tl.liveproto.dev/type/Authorization/)
* Telegram docs : [core.telegram.org/type/Authorization](https://core.telegram.org/type/Authorization)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`authorization`](../../constructor/authorization/README.md) | `#ad01d61d` | Logged-in session |

## Signature

```tl
authorization#ad01d61d flags:# current:flags.0?true official_app:flags.1?true password_pending:flags.2?true encrypted_requests_disabled:flags.3?true call_requests_disabled:flags.4?true unconfirmed:flags.5?true hash:long device_model:string platform:string system_version:string api_id:int app_name:string app_version:string date_created:int date_active:int ip:string country:string region:string = Authorization;
```

## Used by

### Returned by 1

[`auth.acceptLoginToken`](../../method/auth.acceptLoginToken/README.md)

### Contained in 1

[`account.authorizations`](../../constructor/account.authorizations/README.md)

## Layer history

* [Layer 26](../../layer/26/README.md) : Added
