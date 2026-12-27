[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / restrictionReason

# restrictionReason

Restriction reason

```tl
restrictionReason#d072acb4 platform:string reason:string text:string = RestrictionReason;
```

* ID : `#d072acb4`
* Schema : API , Layer 233
* Added : [Layer 105](../../layer/105/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/restrictionReason/](https://tl.liveproto.dev/constructor/restrictionReason/)
* Telegram docs : [core.telegram.org/constructor/restrictionReason](https://core.telegram.org/constructor/restrictionReason)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `platform` | `string` | Required | Platform identifier (ios, android, wp, all, etc.), can be concatenated with a dash as separator (android-ios, ios-wp, etc) |
| `reason` | `string` | Required | Restriction reason (porno, terms, etc.). Ignore this restriction reason if it is contained in the ignore\_restriction\_reasons client configuration parameter |
| `text` | `string` | Required | Error message to be shown to the user |

## Type

[`RestrictionReason`](../../type/RestrictionReason/README.md)

## Related

[`inputReportReasonCopyright`](../../constructor/inputReportReasonCopyright/README.md) , [`inputReportReasonFake`](../../constructor/inputReportReasonFake/README.md) , [`inputReportReasonOther`](../../constructor/inputReportReasonOther/README.md) , [`inputReportReasonPornography`](../../constructor/inputReportReasonPornography/README.md) , [`inputReportReasonSpam`](../../constructor/inputReportReasonSpam/README.md) , [`inputReportReasonViolence`](../../constructor/inputReportReasonViolence/README.md) , [`inputReportReasonChildAbuse`](../../constructor/inputReportReasonChildAbuse/README.md) , [`inputReportReasonGeoIrrelevant`](../../constructor/inputReportReasonGeoIrrelevant/README.md)

## Layer history

* [Layer 105](../../layer/105/README.md) : Added
