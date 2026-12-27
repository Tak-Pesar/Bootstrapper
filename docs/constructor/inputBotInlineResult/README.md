[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputBotInlineResult

# inputBotInlineResult

An inline bot result

```tl
inputBotInlineResult#88bf9319 flags:# id:string type:string title:flags.1?string description:flags.2?string url:flags.3?string thumb:flags.4?InputWebDocument content:flags.5?InputWebDocument send_message:InputBotInlineMessage = InputBotInlineResult;
```

* ID : `#88bf9319`
* Schema : API , Layer 233
* Added : [Layer 45](../../layer/45/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputBotInlineResult/](https://tl.liveproto.dev/constructor/inputBotInlineResult/)
* Telegram docs : [core.telegram.org/constructor/inputBotInlineResult](https://core.telegram.org/constructor/inputBotInlineResult)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `id` | `string` | Required | ID of result |
| `type` | `string` | Required | Result type (see bot API docs) |
| `title` | `string` | Optional `flags.1` | Result title |
| `description` | `string` | Optional `flags.2` | Result description |
| `url` | `string` | Optional `flags.3` | URL of result |
| `thumb` | [`InputWebDocument`](../../type/InputWebDocument/README.md) | Optional `flags.4` | Thumbnail for result |
| `content` | [`InputWebDocument`](../../type/InputWebDocument/README.md) | Optional `flags.5` | Result contents |
| `send_message` | [`InputBotInlineMessage`](../../type/InputBotInlineMessage/README.md) | Required | Message to send when the result is selected |

## Type

[`InputBotInlineResult`](../../type/InputBotInlineResult/README.md)

Other constructors of this type : [`inputBotInlineResultPhoto`](../../constructor/inputBotInlineResultPhoto/README.md) , [`inputBotInlineResultDocument`](../../constructor/inputBotInlineResultDocument/README.md) , [`inputBotInlineResultGame`](../../constructor/inputBotInlineResultGame/README.md)

## Related

[`inputBotInlineResultDocument`](../../constructor/inputBotInlineResultDocument/README.md) , [`inputBotInlineResultGame`](../../constructor/inputBotInlineResultGame/README.md) , [`inputBotInlineResultPhoto`](../../constructor/inputBotInlineResultPhoto/README.md) , [`botInlineResult`](../../constructor/botInlineResult/README.md) , [`botInlineMediaResult`](../../constructor/botInlineMediaResult/README.md) , [`inputBotInlineMessageGame`](../../constructor/inputBotInlineMessageGame/README.md) , [`inputBotInlineMessageID`](../../constructor/inputBotInlineMessageID/README.md) , [`inputBotInlineMessageText`](../../constructor/inputBotInlineMessageText/README.md)

## Layer history

* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 45](../../layer/45/README.md) : Added
