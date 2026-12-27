[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputBotInlineResultPhoto

# inputBotInlineResultPhoto

Photo

```tl
inputBotInlineResultPhoto#a8d864a7 id:string type:string photo:InputPhoto send_message:InputBotInlineMessage = InputBotInlineResult;
```

* ID : `#a8d864a7`
* Schema : API , Layer 233
* Added : [Layer 51](../../layer/51/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputBotInlineResultPhoto/](https://tl.liveproto.dev/constructor/inputBotInlineResultPhoto/)
* Telegram docs : [core.telegram.org/constructor/inputBotInlineResultPhoto](https://core.telegram.org/constructor/inputBotInlineResultPhoto)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `string` | Required | Result ID |
| `type` | `string` | Required | Result type (see bot API docs) |
| `photo` | [`InputPhoto`](../../type/InputPhoto/README.md) | Required | Photo to send |
| `send_message` | [`InputBotInlineMessage`](../../type/InputBotInlineMessage/README.md) | Required | Message to send when the result is selected |

## Type

[`InputBotInlineResult`](../../type/InputBotInlineResult/README.md)

Other constructors of this type : [`inputBotInlineResult`](../../constructor/inputBotInlineResult/README.md) , [`inputBotInlineResultDocument`](../../constructor/inputBotInlineResultDocument/README.md) , [`inputBotInlineResultGame`](../../constructor/inputBotInlineResultGame/README.md)

## Related

[`inputBotInlineResult`](../../constructor/inputBotInlineResult/README.md) , [`inputBotInlineResultDocument`](../../constructor/inputBotInlineResultDocument/README.md) , [`inputBotInlineResultGame`](../../constructor/inputBotInlineResultGame/README.md) , [`botInlineResult`](../../constructor/botInlineResult/README.md) , [`botInlineMediaResult`](../../constructor/botInlineMediaResult/README.md) , [`inputBotInlineMessageGame`](../../constructor/inputBotInlineMessageGame/README.md) , [`inputBotInlineMessageID`](../../constructor/inputBotInlineMessageID/README.md) , [`inputBotInlineMessageText`](../../constructor/inputBotInlineMessageText/README.md)

## Layer history

* [Layer 51](../../layer/51/README.md) : Added
