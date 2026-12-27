[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / botInlineResult

# botInlineResult

Generic result

```tl
botInlineResult#11965f3a flags:# id:string type:string title:flags.1?string description:flags.2?string url:flags.3?string thumb:flags.4?WebDocument content:flags.5?WebDocument send_message:BotInlineMessage = BotInlineResult;
```

* ID : `#11965f3a`
* Schema : API , Layer 233
* Added : [Layer 45](../../layer/45/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/botInlineResult/](https://tl.liveproto.dev/constructor/botInlineResult/)
* Telegram docs : [core.telegram.org/constructor/botInlineResult](https://core.telegram.org/constructor/botInlineResult)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `id` | `string` | Required | Result ID |
| `type` | `string` | Required | Result type (see bot API docs) |
| `title` | `string` | Optional `flags.1` | Result title |
| `description` | `string` | Optional `flags.2` | Result description |
| `url` | `string` | Optional `flags.3` | URL of article or webpage |
| `thumb` | [`WebDocument`](../../type/WebDocument/README.md) | Optional `flags.4` | Thumbnail for the result |
| `content` | [`WebDocument`](../../type/WebDocument/README.md) | Optional `flags.5` | Content of the result |
| `send_message` | [`BotInlineMessage`](../../type/BotInlineMessage/README.md) | Required | Message to send |

## Type

[`BotInlineResult`](../../type/BotInlineResult/README.md)

Other constructors of this type : [`botInlineMediaResult`](../../constructor/botInlineMediaResult/README.md)

## Related

[`botInlineMediaResult`](../../constructor/botInlineMediaResult/README.md) , [`inputBotInlineResult`](../../constructor/inputBotInlineResult/README.md) , [`inputBotInlineResultDocument`](../../constructor/inputBotInlineResultDocument/README.md) , [`inputBotInlineResultGame`](../../constructor/inputBotInlineResultGame/README.md) , [`inputBotInlineResultPhoto`](../../constructor/inputBotInlineResultPhoto/README.md) , [`botInlineMessageText`](../../constructor/botInlineMessageText/README.md) , [`botInlineMessageWidget`](../../constructor/botInlineMessageWidget/README.md) , [`inlineBotSwitchPM`](../../constructor/inlineBotSwitchPM/README.md)

## Layer history

* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 45](../../layer/45/README.md) : Added
