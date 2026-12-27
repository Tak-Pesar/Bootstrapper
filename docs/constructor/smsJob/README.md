[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / smsJob

# smsJob

Info about an SMS job

```tl
smsJob#e6a1eeb8 job_id:string phone_number:string text:string = SmsJob;
```

* ID : `#e6a1eeb8`
* Schema : API , Layer 233
* Added : [Layer 175](../../layer/175/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/smsJob/](https://tl.liveproto.dev/constructor/smsJob/)
* Telegram docs : [core.telegram.org/constructor/smsJob](https://core.telegram.org/constructor/smsJob)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `job_id` | `string` | Required | Job ID |
| `phone_number` | `string` | Required | Destination phone number |
| `text` | `string` | Required | Text |

## Type

[`SmsJob`](../../type/SmsJob/README.md)

## Related

[`updateSmsJob`](../../constructor/updateSmsJob/README.md)

## Layer history

* [Layer 175](../../layer/175/README.md) : Added
