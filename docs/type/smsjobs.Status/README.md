[Overview](../../README.md) / [Types](../../types.md) / [smsjobs](../../types.md#smsjobs) / Status

# smsjobs.Status

Status

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/smsjobs.Status/](https://tl.liveproto.dev/type/smsjobs.Status/)
* Telegram docs : [core.telegram.org/type/smsjobs.Status](https://core.telegram.org/type/smsjobs.Status)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`smsjobs.status`](../../constructor/smsjobs.status/README.md) | `#2aee9191` | Status |

## Signature

```tl
smsjobs.status#2aee9191 flags:# allow_international:flags.0?true recent_sent:int recent_since:int recent_remains:int total_sent:int total_since:int last_gift_slug:flags.1?string terms_url:string = smsjobs.Status;
```

## Used by

### Returned by 1

[`smsjobs.getStatus`](../../method/smsjobs.getStatus/README.md)

## Layer history

* [Layer 175](../../layer/175/README.md) : Added
