[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputBusinessAwayMessage

# inputBusinessAwayMessage

Describes a Telegram Business away message, automatically sent to users writing to us when we're offline, during closing hours, while we're on vacation, or in some other custom time period when we cannot immediately answer to the user

```tl
inputBusinessAwayMessage#832175e0 flags:# offline_only:flags.0?true shortcut_id:int schedule:BusinessAwayMessageSchedule recipients:InputBusinessRecipients = InputBusinessAwayMessage;
```

* ID : `#832175e0`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputBusinessAwayMessage/](https://tl.liveproto.dev/constructor/inputBusinessAwayMessage/)
* Telegram docs : [core.telegram.org/constructor/inputBusinessAwayMessage](https://core.telegram.org/constructor/inputBusinessAwayMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `offline_only` | `true` | Flag `flags.0` | If set, the messages will not be sent if the account was online in the last 10 minutes |
| `shortcut_id` | `int` | Required | ID of a quick reply shorcut, containing the away messages to send, see here for more info |
| `schedule` | [`BusinessAwayMessageSchedule`](../../type/BusinessAwayMessageSchedule/README.md) | Required | Specifies when should the away messages be sent |
| `recipients` | [`InputBusinessRecipients`](../../type/InputBusinessRecipients/README.md) | Required | Allowed recipients for the away messages |

## Type

[`InputBusinessAwayMessage`](../../type/InputBusinessAwayMessage/README.md)

## Related

[`businessAwayMessage`](../../constructor/businessAwayMessage/README.md) , [`inputBusinessGreetingMessage`](../../constructor/inputBusinessGreetingMessage/README.md) , [`businessAwayMessageScheduleAlways`](../../constructor/businessAwayMessageScheduleAlways/README.md) , [`businessAwayMessageScheduleCustom`](../../constructor/businessAwayMessageScheduleCustom/README.md) , [`businessAwayMessageScheduleOutsideWorkHours`](../../constructor/businessAwayMessageScheduleOutsideWorkHours/README.md) , [`businessGreetingMessage`](../../constructor/businessGreetingMessage/README.md) , [`inputBusinessIntro`](../../constructor/inputBusinessIntro/README.md) , [`inputBusinessRecipients`](../../constructor/inputBusinessRecipients/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
