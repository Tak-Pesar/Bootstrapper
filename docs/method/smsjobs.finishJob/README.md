[Overview](../../README.md) / [Methods](../../methods.md) / [smsjobs](../../methods.md#smsjobs) / finishJob

# smsjobs.finishJob

Finish an SMS job (official clients only)

```tl
smsjobs.finishJob#4f1ebf24 flags:# job_id:string error:flags.0?string = Bool;
```

* ID : `#4f1ebf24`
* Schema : API , Layer 233
* Added : [Layer 175](../../layer/175/README.md)
* LiveProto TL : [tl.liveproto.dev/method/smsjobs.finishJob/](https://tl.liveproto.dev/method/smsjobs.finishJob/)
* Telegram docs : [core.telegram.org/method/smsjobs.finishJob](https://core.telegram.org/method/smsjobs.finishJob)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `job_id` | `string` | Required | Job ID |
| `error` | `string` | Optional `flags.0` | If failed, the error |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `SMSJOB_ID_INVALID` | The specified job ID is invalid |

## Related

[`smsjobs.getSmsJob`](../../method/smsjobs.getSmsJob/README.md)

## Layer history

* [Layer 175](../../layer/175/README.md) : Added
