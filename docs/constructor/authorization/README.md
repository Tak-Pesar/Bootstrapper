[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / authorization

# authorization

Logged-in session

```tl
authorization#ad01d61d flags:# current:flags.0?true official_app:flags.1?true password_pending:flags.2?true encrypted_requests_disabled:flags.3?true call_requests_disabled:flags.4?true unconfirmed:flags.5?true hash:long device_model:string platform:string system_version:string api_id:int app_name:string app_version:string date_created:int date_active:int ip:string country:string region:string = Authorization;
```

* ID : `#ad01d61d`
* Schema : API , Layer 233
* Added : [Layer 27](../../layer/27/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/authorization/](https://tl.liveproto.dev/constructor/authorization/)
* Telegram docs : [core.telegram.org/constructor/authorization](https://core.telegram.org/constructor/authorization)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `current` | `true` | Flag `flags.0` | Whether this is the current session |
| `official_app` | `true` | Flag `flags.1` | Whether the session is from an official app |
| `password_pending` | `true` | Flag `flags.2` | Whether the session is still waiting for a 2FA password |
| `encrypted_requests_disabled` | `true` | Flag `flags.3` | Whether this session will accept encrypted chats |
| `call_requests_disabled` | `true` | Flag `flags.4` | Whether this session will accept phone calls |
| `unconfirmed` | `true` | Flag `flags.5` | Whether the session is unconfirmed, see here for more info |
| `hash` | `long` | Required | Identifier |
| `device_model` | `string` | Required | Device model |
| `platform` | `string` | Required | Platform |
| `system_version` | `string` | Required | System version |
| `api_id` | `int` | Required | API ID |
| `app_name` | `string` | Required | App name |
| `app_version` | `string` | Required | App version |
| `date_created` | `int` | Required | When was the session created |
| `date_active` | `int` | Required | When was the session last active |
| `ip` | `string` | Required | Last known IP |
| `country` | `string` | Required | Country determined from IP |
| `region` | `string` | Required | Region determined from IP |

## Type

[`Authorization`](../../type/Authorization/README.md)

## Related

[`webAuthorization`](../../constructor/webAuthorization/README.md) , [`updateNewAuthorization`](../../constructor/updateNewAuthorization/README.md)

## Layer history

* [Layer 238](../../layer/238/README.md) : Changed
* [Layer 237](../../layer/237/README.md) : Changed
* [Layer 163](../../layer/163/README.md) : Changed
* [Layer 135](../../layer/135/README.md) : Changed
* [Layer 88](../../layer/88/README.md) : Changed
* [Layer 27](../../layer/27/README.md) : Added
