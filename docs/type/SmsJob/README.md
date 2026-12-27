[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / SmsJob

# SmsJob

Info about an SMS job

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/SmsJob/](https://tl.liveproto.dev/type/SmsJob/)
* Telegram docs : [core.telegram.org/type/SmsJob](https://core.telegram.org/type/SmsJob)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`smsJob`](../../constructor/smsJob/README.md) | `#e6a1eeb8` | Info about an SMS job |

## Signature

```tl
smsJob#e6a1eeb8 job_id:string phone_number:string text:string = SmsJob;
```

## Used by

### Returned by 1

[`smsjobs.getSmsJob`](../../method/smsjobs.getSmsJob/README.md)

## Layer history

* [Layer 175](../../layer/175/README.md) : Added
