[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputBotInlineMessageID

# inputBotInlineMessageID

Represents a sent inline message from the perspective of a bot (legacy constructor)

```tl
inputBotInlineMessageID#890c3d89 dc_id:int id:long access_hash:long = InputBotInlineMessageID;
```

* ID : `#890c3d89`
* Schema : API , Layer 233
* Added : [Layer 51](../../layer/51/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputBotInlineMessageID/](https://tl.liveproto.dev/constructor/inputBotInlineMessageID/)
* Telegram docs : [core.telegram.org/constructor/inputBotInlineMessageID](https://core.telegram.org/constructor/inputBotInlineMessageID)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `dc_id` | `int` | Required | DC ID to use when working with this inline message |
| `id` | `long` | Required | ID of message, contains both the (32-bit, legacy) owner ID and the message ID, used only for Bot API backwards compatibility with 32-bit user ID |
| `access_hash` | `long` | Required | Access hash of message |

## Type

[`InputBotInlineMessageID`](../../type/InputBotInlineMessageID/README.md)

Other constructors of this type : [`inputBotInlineMessageID64`](../../constructor/inputBotInlineMessageID64/README.md)

## Related

[`inputBotInlineMessageID64`](../../constructor/inputBotInlineMessageID64/README.md) , [`inputBotInlineMessageWidgetId`](../../constructor/inputBotInlineMessageWidgetId/README.md) , [`inputBotInlineMessageGame`](../../constructor/inputBotInlineMessageGame/README.md) , [`inputBotInlineMessageText`](../../constructor/inputBotInlineMessageText/README.md) , [`inputBotInlineMessageWidget`](../../constructor/inputBotInlineMessageWidget/README.md) , [`inputBotInlineMessageMediaAuto`](../../constructor/inputBotInlineMessageMediaAuto/README.md) , [`inputBotInlineMessageMediaContact`](../../constructor/inputBotInlineMessageMediaContact/README.md) , [`inputBotInlineMessageMediaGeo`](../../constructor/inputBotInlineMessageMediaGeo/README.md)

## Layer history

* [Layer 51](../../layer/51/README.md) : Added
