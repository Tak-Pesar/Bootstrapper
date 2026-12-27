[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / toggleBotInAttachMenu

# messages.toggleBotInAttachMenu

Enable or disable web bot attachment menu

```tl
messages.toggleBotInAttachMenu#69f59d69 flags:# write_allowed:flags.0?true bot:InputUser enabled:Bool = Bool;
```

* ID : `#69f59d69`
* Schema : API , Layer 233
* Added : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.toggleBotInAttachMenu/](https://tl.liveproto.dev/method/messages.toggleBotInAttachMenu/)
* Telegram docs : [core.telegram.org/method/messages.toggleBotInAttachMenu](https://core.telegram.org/method/messages.toggleBotInAttachMenu)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `write_allowed` | `true` | Flag `flags.0` | Whether the user authorizes the bot to write messages to them, if requested by [attachMenuBot](../../constructor/attachMenuBot/README.md).request\_write\_access |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | Bot ID |
| `enabled` | [`Bool`](../../type/Bool/README.md) | Required | Toggle |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |

## Related

[`messages.getAttachMenuBot`](../../method/messages.getAttachMenuBot/README.md) , [`messages.getAttachMenuBots`](../../method/messages.getAttachMenuBots/README.md) , [`messages.startBot`](../../method/messages.startBot/README.md) , [`messages.getBotApp`](../../method/messages.getBotApp/README.md) , [`messages.editInlineBotMessage`](../../method/messages.editInlineBotMessage/README.md) , [`messages.getBotCallbackAnswer`](../../method/messages.getBotCallbackAnswer/README.md) , [`messages.getInlineBotResults`](../../method/messages.getInlineBotResults/README.md) , [`messages.sendBotRequestedPeer`](../../method/messages.sendBotRequestedPeer/README.md)

## Layer history

* [Layer 151](../../layer/151/README.md) : Changed
* [Layer 140](../../layer/140/README.md) : Added
