[Overview](../../README.md) / [Methods](../../methods.md) / [smsjobs](../../methods.md#smsjobs) / getSmsJob

# smsjobs.getSmsJob

Get info about an SMS job (official clients only)

```tl
smsjobs.getSmsJob#778d902f job_id:string = SmsJob;
```

* ID : `#778d902f`
* Schema : API , Layer 233
* Added : [Layer 175](../../layer/175/README.md)
* LiveProto TL : [tl.liveproto.dev/method/smsjobs.getSmsJob/](https://tl.liveproto.dev/method/smsjobs.getSmsJob/)
* Telegram docs : [core.telegram.org/method/smsjobs.getSmsJob](https://core.telegram.org/method/smsjobs.getSmsJob)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `job_id` | `string` | Required | Job ID |

## Result

[`SmsJob`](../../type/SmsJob/README.md)

Constructors that can be returned : [`smsJob`](../../constructor/smsJob/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `SMSJOB_ID_INVALID` | The specified job ID is invalid |

## Related

[`smsjobs.finishJob`](../../method/smsjobs.finishJob/README.md)

## Layer history

* [Layer 175](../../layer/175/README.md) : Added
