[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputBotInlineMessageID64

# inputBotInlineMessageID64

Represents a sent inline message from the perspective of a bot

```tl
inputBotInlineMessageID64#b6d915d7 dc_id:int owner_id:long id:int access_hash:long = InputBotInlineMessageID;
```

* ID : `#b6d915d7`
* Schema : API , Layer 233
* Added : [Layer 133](../../layer/133/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputBotInlineMessageID64/](https://tl.liveproto.dev/constructor/inputBotInlineMessageID64/)
* Telegram docs : [core.telegram.org/constructor/inputBotInlineMessageID64](https://core.telegram.org/constructor/inputBotInlineMessageID64)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `dc_id` | `int` | Required | DC ID to use when working with this inline message |
| `owner_id` | `long` | Required | ID of the owner of this message |
| `id` | `int` | Required | ID of message |
| `access_hash` | `long` | Required | Access hash of message |

## Type

[`InputBotInlineMessageID`](../../type/InputBotInlineMessageID/README.md)

Other constructors of this type : [`inputBotInlineMessageID`](../../constructor/inputBotInlineMessageID/README.md)

## Related

[`inputBotInlineMessageID`](../../constructor/inputBotInlineMessageID/README.md) , [`inputBotInlineMessageWidgetId`](../../constructor/inputBotInlineMessageWidgetId/README.md) , [`inputBotInlineMessageGame`](../../constructor/inputBotInlineMessageGame/README.md) , [`inputBotInlineMessageText`](../../constructor/inputBotInlineMessageText/README.md) , [`inputBotInlineMessageWidget`](../../constructor/inputBotInlineMessageWidget/README.md) , [`inputBotInlineMessageMediaAuto`](../../constructor/inputBotInlineMessageMediaAuto/README.md) , [`inputBotInlineMessageMediaContact`](../../constructor/inputBotInlineMessageMediaContact/README.md) , [`inputBotInlineMessageMediaGeo`](../../constructor/inputBotInlineMessageMediaGeo/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Added
