[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / businessGreetingMessage

# businessGreetingMessage

Describes a Telegram Business greeting, automatically sent to new users writing to us in private for the first time, or after a certain inactivity period

```tl
businessGreetingMessage#e519abab shortcut_id:int recipients:BusinessRecipients no_activity_days:int = BusinessGreetingMessage;
```

* ID : `#e519abab`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/businessGreetingMessage/](https://tl.liveproto.dev/constructor/businessGreetingMessage/)
* Telegram docs : [core.telegram.org/constructor/businessGreetingMessage](https://core.telegram.org/constructor/businessGreetingMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `shortcut_id` | `int` | Required | ID of a quick reply shorcut, containing the greeting messages to send, see here for more info |
| `recipients` | [`BusinessRecipients`](../../type/BusinessRecipients/README.md) | Required | Allowed recipients for the greeting messages |
| `no_activity_days` | `int` | Required | The number of days after which a private chat will be considered as inactive; currently, must be one of 7, 14, 21, or 28 |

## Type

[`BusinessGreetingMessage`](../../type/BusinessGreetingMessage/README.md)

## Related

[`inputBusinessGreetingMessage`](../../constructor/inputBusinessGreetingMessage/README.md) , [`businessAwayMessage`](../../constructor/businessAwayMessage/README.md) , [`inputBusinessAwayMessage`](../../constructor/inputBusinessAwayMessage/README.md) , [`businessAwayMessageScheduleAlways`](../../constructor/businessAwayMessageScheduleAlways/README.md) , [`businessAwayMessageScheduleCustom`](../../constructor/businessAwayMessageScheduleCustom/README.md) , [`updateBotDeleteBusinessMessage`](../../constructor/updateBotDeleteBusinessMessage/README.md) , [`updateBotEditBusinessMessage`](../../constructor/updateBotEditBusinessMessage/README.md) , [`updateBotNewBusinessMessage`](../../constructor/updateBotNewBusinessMessage/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
