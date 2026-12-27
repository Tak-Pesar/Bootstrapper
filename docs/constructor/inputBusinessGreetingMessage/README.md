[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputBusinessGreetingMessage

# inputBusinessGreetingMessage

Describes a Telegram Business greeting, automatically sent to new users writing to us in private for the first time, or after a certain inactivity period

```tl
inputBusinessGreetingMessage#194cb3b shortcut_id:int recipients:InputBusinessRecipients no_activity_days:int = InputBusinessGreetingMessage;
```

* ID : `#0194cb3b`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputBusinessGreetingMessage/](https://tl.liveproto.dev/constructor/inputBusinessGreetingMessage/)
* Telegram docs : [core.telegram.org/constructor/inputBusinessGreetingMessage](https://core.telegram.org/constructor/inputBusinessGreetingMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `shortcut_id` | `int` | Required | ID of a quick reply shorcut, containing the greeting messages to send, see here for more info |
| `recipients` | [`InputBusinessRecipients`](../../type/InputBusinessRecipients/README.md) | Required | Allowed recipients for the greeting messages |
| `no_activity_days` | `int` | Required | The number of days after which a private chat will be considered as inactive; currently, must be one of 7, 14, 21, or 28 |

## Type

[`InputBusinessGreetingMessage`](../../type/InputBusinessGreetingMessage/README.md)

## Related

[`businessGreetingMessage`](../../constructor/businessGreetingMessage/README.md) , [`inputBusinessAwayMessage`](../../constructor/inputBusinessAwayMessage/README.md) , [`businessAwayMessage`](../../constructor/businessAwayMessage/README.md) , [`inputBusinessIntro`](../../constructor/inputBusinessIntro/README.md) , [`inputBusinessRecipients`](../../constructor/inputBusinessRecipients/README.md) , [`inputInvoiceMessage`](../../constructor/inputInvoiceMessage/README.md) , [`inputMessageID`](../../constructor/inputMessageID/README.md) , [`inputMessagePinned`](../../constructor/inputMessagePinned/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
