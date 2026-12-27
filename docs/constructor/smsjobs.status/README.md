[Overview](../../README.md) / [Constructors](../../constructors.md) / [smsjobs](../../constructors.md#smsjobs) / status

# smsjobs.status

Status

```tl
smsjobs.status#2aee9191 flags:# allow_international:flags.0?true recent_sent:int recent_since:int recent_remains:int total_sent:int total_since:int last_gift_slug:flags.1?string terms_url:string = smsjobs.Status;
```

* ID : `#2aee9191`
* Schema : API , Layer 233
* Added : [Layer 175](../../layer/175/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/smsjobs.status/](https://tl.liveproto.dev/constructor/smsjobs.status/)
* Telegram docs : [core.telegram.org/constructor/smsjobs.status](https://core.telegram.org/constructor/smsjobs.status)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `allow_international` | `true` | Flag `flags.0` | Allow international numbers |
| `recent_sent` | `int` | Required | Recently sent |
| `recent_since` | `int` | Required | Since |
| `recent_remains` | `int` | Required | Remaining |
| `total_sent` | `int` | Required | Total sent |
| `total_since` | `int` | Required | Total since |
| `last_gift_slug` | `string` | Optional `flags.1` | Last gift deep link |
| `terms_url` | `string` | Required | Terms of service URL |

## Type

[`smsjobs.Status`](../../type/smsjobs.Status/README.md)

## Layer history

* [Layer 175](../../layer/175/README.md) : Added
