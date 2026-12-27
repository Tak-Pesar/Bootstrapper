[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputMessageCallbackQuery

# inputMessageCallbackQuery

Used by bots for fetching information about the message that originated a callback query

```tl
inputMessageCallbackQuery#acfa1a7e id:int query_id:long = InputMessage;
```

* ID : `#acfa1a7e`
* Schema : API , Layer 233
* Added : [Layer 121](../../layer/121/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputMessageCallbackQuery/](https://tl.liveproto.dev/constructor/inputMessageCallbackQuery/)
* Telegram docs : [core.telegram.org/constructor/inputMessageCallbackQuery](https://core.telegram.org/constructor/inputMessageCallbackQuery)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `int` | Required | Message ID |
| `query_id` | `long` | Required | Callback query ID |

## Type

[`InputMessage`](../../type/InputMessage/README.md)

Other constructors of this type : [`inputMessageID`](../../constructor/inputMessageID/README.md) , [`inputMessageReplyTo`](../../constructor/inputMessageReplyTo/README.md) , [`inputMessagePinned`](../../constructor/inputMessagePinned/README.md)

## Related

[`inputInvoiceMessage`](../../constructor/inputInvoiceMessage/README.md) , [`inputMessageID`](../../constructor/inputMessageID/README.md) , [`inputMessagePinned`](../../constructor/inputMessagePinned/README.md) , [`inputRichMessage`](../../constructor/inputRichMessage/README.md) , [`inputBusinessAwayMessage`](../../constructor/inputBusinessAwayMessage/README.md) , [`inputBusinessGreetingMessage`](../../constructor/inputBusinessGreetingMessage/README.md) , [`inputChannelFromMessage`](../../constructor/inputChannelFromMessage/README.md) , [`inputMessageReadMetric`](../../constructor/inputMessageReadMetric/README.md)

## Layer history

* [Layer 121](../../layer/121/README.md) : Added
