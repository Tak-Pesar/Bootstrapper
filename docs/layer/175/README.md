[Overview](../../README.md) / [Layers](../../layers.md) / Layer 175

# Layer 175

Compared with layer 174

* Date : 2024-03-08
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/0c991466f5b1918178d0d878af6b86050b997b7b/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 174](../../layer/174/README.md)
* Next : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/175/](https://tl.liveproto.dev/layer/175/)

## Methods `+7`

### Added 7

```diff
+ smsjobs.finishJob#4f1ebf24 flags:# job_id:string error:flags.0?string = Bool;
+ smsjobs.getSmsJob#778d902f job_id:string = SmsJob;
+ smsjobs.getStatus#10a698e8 = smsjobs.Status;
+ smsjobs.isEligibleToJoin#edc39d0 = smsjobs.EligibilityToJoin;
+ smsjobs.join#a74ece2d = Bool;
+ smsjobs.leave#9898ad73 = Bool;
+ smsjobs.updateSettings#93fa0bf flags:# allow_international:flags.0?true = Bool;
```

[`smsjobs.finishJob`](../../method/smsjobs.finishJob/README.md) , [`smsjobs.getSmsJob`](../../method/smsjobs.getSmsJob/README.md) , [`smsjobs.getStatus`](../../method/smsjobs.getStatus/README.md) , [`smsjobs.isEligibleToJoin`](../../method/smsjobs.isEligibleToJoin/README.md) , [`smsjobs.join`](../../method/smsjobs.join/README.md) , [`smsjobs.leave`](../../method/smsjobs.leave/README.md) , [`smsjobs.updateSettings`](../../method/smsjobs.updateSettings/README.md)

## Constructors `+4`

### Added 4

```diff
+ smsJob#e6a1eeb8 job_id:string phone_number:string text:string = SmsJob;
+ smsjobs.eligibleToJoin#dc8b44cf terms_url:string monthly_sent_sms:int = smsjobs.EligibilityToJoin;
+ smsjobs.status#2aee9191 flags:# allow_international:flags.0?true recent_sent:int recent_since:int recent_remains:int total_sent:int total_since:int last_gift_slug:flags.1?string terms_url:string = smsjobs.Status;
+ updateSmsJob#f16269d4 job_id:string = Update;
```

[`smsJob`](../../constructor/smsJob/README.md) , [`smsjobs.eligibleToJoin`](../../constructor/smsjobs.eligibleToJoin/README.md) , [`smsjobs.status`](../../constructor/smsjobs.status/README.md) , [`updateSmsJob`](../../constructor/updateSmsJob/README.md)

## Types `+3`

### Added 3

[`SmsJob`](../../type/SmsJob/README.md) , [`smsjobs.EligibilityToJoin`](../../type/smsjobs.EligibilityToJoin/README.md) , [`smsjobs.Status`](../../type/smsjobs.Status/README.md)
