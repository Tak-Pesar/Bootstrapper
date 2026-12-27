[Overview](../../README.md) / [Methods](../../methods.md) / [global](../../methods.md#global) / initConnection

# initConnection

Initialize connection

```tl
initConnection#c1cd5ea9 {X:Type} flags:# api_id:int device_model:string system_version:string app_version:string system_lang_code:string lang_pack:string lang_code:string proxy:flags.0?InputClientProxy params:flags.1?JSONValue query:!X = X;
```

* ID : `#c1cd5ea9`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/initConnection/](https://tl.liveproto.dev/method/initConnection/)
* Telegram docs : [core.telegram.org/method/initConnection](https://core.telegram.org/method/initConnection)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `api_id` | `int` | Required | Application identifier (see. App configuration) |
| `device_model` | `string` | Required | Device model |
| `system_version` | `string` | Required | Operation system version |
| `app_version` | `string` | Required | Application version |
| `system_lang_code` | `string` | Required | Code for the language used on the device's OS, ISO 639-1 standard |
| `lang_pack` | `string` | Required | Platform identifier (i.e. android, tdesktop, etc) |
| `lang_code` | `string` | Required | Either an ISO 639-1 language code or a language pack name obtained from a language pack link |
| `proxy` | [`InputClientProxy`](../../type/InputClientProxy/README.md) | Optional `flags.0` | Info about an MTProto proxy |
| `params` | [`JSONValue`](../../type/JSONValue/README.md) | Optional `flags.1` | Additional initConnection parameters. For now, only the tz\_offset field is supported, for specifying the timezone offset in seconds |
| `query` | `!X` | Required | The query itself |

## Result

`X`

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CONNECTION_LAYER_INVALID` | Layer invalid |

## Related

[`invokeWithBusinessConnection`](../../method/invokeWithBusinessConnection/README.md)

## Layer history

* [Layer 112](../../layer/112/README.md) : Changed
* [Layer 78](../../layer/78/README.md) : Changed
* [Layer 67](../../layer/67/README.md) : Changed
* [Layer 25](../../layer/25/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
