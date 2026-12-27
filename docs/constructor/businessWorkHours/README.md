[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / businessWorkHours

# businessWorkHours

Specifies a set of Telegram Business opening hours

```tl
businessWorkHours#8c92b098 flags:# open_now:flags.0?true timezone_id:string weekly_open:Vector<BusinessWeeklyOpen> = BusinessWorkHours;
```

* ID : `#8c92b098`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/businessWorkHours/](https://tl.liveproto.dev/constructor/businessWorkHours/)
* Telegram docs : [core.telegram.org/constructor/businessWorkHours](https://core.telegram.org/constructor/businessWorkHours)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `open_now` | `true` | Flag `flags.0` | Ignored if set while invoking [account.updateBusinessWorkHours](../../method/account.updateBusinessWorkHours/README.md), only returned by the server in [userFull](../../constructor/userFull/README.md).business\_work\_hours, indicating whether the business is currently open according to the current time and the values in weekly\_open and timezone |
| `timezone_id` | `string` | Required | An ID of one of the timezones returned by [help.getTimezonesList](../../method/help.getTimezonesList/README.md). The timezone ID is contained timezone.id, a human-readable, localized name of the timezone is available in timezone.name and the timezone.utc\_offset field contains the UTC offset in seconds, which may be displayed in hh:mm format by the client together with the human-readable name (i.e. $name UTC -01:00) |
| `weekly_open` | `Vector<`[`BusinessWeeklyOpen`](../../type/BusinessWeeklyOpen/README.md)`>` | Required | A list of time intervals (max 28) represented by [businessWeeklyOpen](../../constructor/businessWeeklyOpen/README.md) , indicating the opening hours of their business |

## Type

[`BusinessWorkHours`](../../type/BusinessWorkHours/README.md)

## Related

[`businessAwayMessageScheduleOutsideWorkHours`](../../constructor/businessAwayMessageScheduleOutsideWorkHours/README.md) , [`businessIntro`](../../constructor/businessIntro/README.md) , [`businessLocation`](../../constructor/businessLocation/README.md) , [`businessRecipients`](../../constructor/businessRecipients/README.md) , [`botBusinessConnection`](../../constructor/botBusinessConnection/README.md) , [`businessAwayMessage`](../../constructor/businessAwayMessage/README.md) , [`businessBotRecipients`](../../constructor/businessBotRecipients/README.md) , [`businessBotRights`](../../constructor/businessBotRights/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
