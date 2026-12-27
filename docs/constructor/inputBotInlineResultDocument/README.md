[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputBotInlineResultDocument

# inputBotInlineResultDocument

Document (media of any type except for photos)

```tl
inputBotInlineResultDocument#fff8fdc4 flags:# id:string type:string title:flags.1?string description:flags.2?string document:InputDocument send_message:InputBotInlineMessage = InputBotInlineResult;
```

* ID : `#fff8fdc4`
* Schema : API , Layer 233
* Added : [Layer 51](../../layer/51/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputBotInlineResultDocument/](https://tl.liveproto.dev/constructor/inputBotInlineResultDocument/)
* Telegram docs : [core.telegram.org/constructor/inputBotInlineResultDocument](https://core.telegram.org/constructor/inputBotInlineResultDocument)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `id` | `string` | Required | Result ID |
| `type` | `string` | Required | Result type (see bot API docs) |
| `title` | `string` | Optional `flags.1` | Result title |
| `description` | `string` | Optional `flags.2` | Result description |
| `document` | [`InputDocument`](../../type/InputDocument/README.md) | Required | Document to send |
| `send_message` | [`InputBotInlineMessage`](../../type/InputBotInlineMessage/README.md) | Required | Message to send when the result is selected |

## Type

[`InputBotInlineResult`](../../type/InputBotInlineResult/README.md)

Other constructors of this type : [`inputBotInlineResult`](../../constructor/inputBotInlineResult/README.md) , [`inputBotInlineResultPhoto`](../../constructor/inputBotInlineResultPhoto/README.md) , [`inputBotInlineResultGame`](../../constructor/inputBotInlineResultGame/README.md)

## Related

[`inputBotInlineResult`](../../constructor/inputBotInlineResult/README.md) , [`inputBotInlineResultGame`](../../constructor/inputBotInlineResultGame/README.md) , [`inputBotInlineResultPhoto`](../../constructor/inputBotInlineResultPhoto/README.md) , [`botInlineResult`](../../constructor/botInlineResult/README.md) , [`botInlineMediaResult`](../../constructor/botInlineMediaResult/README.md) , [`inputBotInlineMessageGame`](../../constructor/inputBotInlineMessageGame/README.md) , [`inputBotInlineMessageID`](../../constructor/inputBotInlineMessageID/README.md) , [`inputBotInlineMessageText`](../../constructor/inputBotInlineMessageText/README.md)

## Layer history

* [Layer 51](../../layer/51/README.md) : Added
