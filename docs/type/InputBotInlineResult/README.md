[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputBotInlineResult

# InputBotInlineResult

Inline bot result

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputBotInlineResult/](https://tl.liveproto.dev/type/InputBotInlineResult/)
* Telegram docs : [core.telegram.org/type/InputBotInlineResult](https://core.telegram.org/type/InputBotInlineResult)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputBotInlineResult`](../../constructor/inputBotInlineResult/README.md) | `#88bf9319` | An inline bot result |
| [`inputBotInlineResultPhoto`](../../constructor/inputBotInlineResultPhoto/README.md) | `#a8d864a7` | Photo |
| [`inputBotInlineResultDocument`](../../constructor/inputBotInlineResultDocument/README.md) | `#fff8fdc4` | Document (media of any type except for photos) |
| [`inputBotInlineResultGame`](../../constructor/inputBotInlineResultGame/README.md) | `#4fa417f2` | Game |

## Signature

```tl
inputBotInlineResult#88bf9319 flags:# id:string type:string title:flags.1?string description:flags.2?string url:flags.3?string thumb:flags.4?InputWebDocument content:flags.5?InputWebDocument send_message:InputBotInlineMessage = InputBotInlineResult;
inputBotInlineResultPhoto#a8d864a7 id:string type:string photo:InputPhoto send_message:InputBotInlineMessage = InputBotInlineResult;
inputBotInlineResultDocument#fff8fdc4 flags:# id:string type:string title:flags.1?string description:flags.2?string document:InputDocument send_message:InputBotInlineMessage = InputBotInlineResult;
inputBotInlineResultGame#4fa417f2 id:string short_name:string send_message:InputBotInlineMessage = InputBotInlineResult;
```

## Used by

### Accepted by 4

[`messages.savePreparedInlineMessage`](../../method/messages.savePreparedInlineMessage/README.md) , [`messages.sendWebViewResultMessage`](../../method/messages.sendWebViewResultMessage/README.md) , [`messages.setBotGuestChatResult`](../../method/messages.setBotGuestChatResult/README.md) , [`messages.setInlineBotResults`](../../method/messages.setInlineBotResults/README.md)

## Layer history

* [Layer 45](../../layer/45/README.md) : Added
