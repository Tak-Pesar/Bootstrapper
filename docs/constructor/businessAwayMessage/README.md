[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / businessAwayMessage

# businessAwayMessage

Describes a Telegram Business away message, automatically sent to users writing to us when we're offline, during closing hours, while we're on vacation, or in some other custom time period when we cannot immediately answer to the user

```tl
businessAwayMessage#ef156a5c flags:# offline_only:flags.0?true shortcut_id:int schedule:BusinessAwayMessageSchedule recipients:BusinessRecipients = BusinessAwayMessage;
```

* ID : `#ef156a5c`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/businessAwayMessage/](https://tl.liveproto.dev/constructor/businessAwayMessage/)
* Telegram docs : [core.telegram.org/constructor/businessAwayMessage](https://core.telegram.org/constructor/businessAwayMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `offline_only` | `true` | Flag `flags.0` | If set, the messages will not be sent if the account was online in the last 10 minutes |
| `shortcut_id` | `int` | Required | ID of a quick reply shorcut, containing the away messages to send, see here for more info |
| `schedule` | [`BusinessAwayMessageSchedule`](../../type/BusinessAwayMessageSchedule/README.md) | Required | Specifies when should the away messages be sent |
| `recipients` | [`BusinessRecipients`](../../type/BusinessRecipients/README.md) | Required | Allowed recipients for the away messages |

## Type

[`BusinessAwayMessage`](../../type/BusinessAwayMessage/README.md)

## Related

[`inputBusinessAwayMessage`](../../constructor/inputBusinessAwayMessage/README.md) , [`businessAwayMessageScheduleAlways`](../../constructor/businessAwayMessageScheduleAlways/README.md) , [`businessAwayMessageScheduleCustom`](../../constructor/businessAwayMessageScheduleCustom/README.md) , [`businessAwayMessageScheduleOutsideWorkHours`](../../constructor/businessAwayMessageScheduleOutsideWorkHours/README.md) , [`businessGreetingMessage`](../../constructor/businessGreetingMessage/README.md) , [`inputBusinessGreetingMessage`](../../constructor/inputBusinessGreetingMessage/README.md) , [`updateBotDeleteBusinessMessage`](../../constructor/updateBotDeleteBusinessMessage/README.md) , [`updateBotEditBusinessMessage`](../../constructor/updateBotEditBusinessMessage/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
