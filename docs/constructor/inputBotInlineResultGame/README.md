[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputBotInlineResultGame

# inputBotInlineResultGame

Game

```tl
inputBotInlineResultGame#4fa417f2 id:string short_name:string send_message:InputBotInlineMessage = InputBotInlineResult;
```

* ID : `#4fa417f2`
* Schema : API , Layer 233
* Added : [Layer 57](../../layer/57/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputBotInlineResultGame/](https://tl.liveproto.dev/constructor/inputBotInlineResultGame/)
* Telegram docs : [core.telegram.org/constructor/inputBotInlineResultGame](https://core.telegram.org/constructor/inputBotInlineResultGame)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `string` | Required | Result ID |
| `short_name` | `string` | Required | Game short name |
| `send_message` | [`InputBotInlineMessage`](../../type/InputBotInlineMessage/README.md) | Required | Message to send when the result is selected |

## Type

[`InputBotInlineResult`](../../type/InputBotInlineResult/README.md)

Other constructors of this type : [`inputBotInlineResult`](../../constructor/inputBotInlineResult/README.md) , [`inputBotInlineResultPhoto`](../../constructor/inputBotInlineResultPhoto/README.md) , [`inputBotInlineResultDocument`](../../constructor/inputBotInlineResultDocument/README.md)

## Related

[`inputBotInlineResult`](../../constructor/inputBotInlineResult/README.md) , [`inputBotInlineMessageGame`](../../constructor/inputBotInlineMessageGame/README.md) , [`inputBotInlineResultDocument`](../../constructor/inputBotInlineResultDocument/README.md) , [`inputBotInlineResultPhoto`](../../constructor/inputBotInlineResultPhoto/README.md) , [`botInlineResult`](../../constructor/botInlineResult/README.md) , [`botInlineMediaResult`](../../constructor/botInlineMediaResult/README.md) , [`inputBotInlineMessageID`](../../constructor/inputBotInlineMessageID/README.md) , [`inputBotInlineMessageText`](../../constructor/inputBotInlineMessageText/README.md)

## Layer history

* [Layer 57](../../layer/57/README.md) : Added
