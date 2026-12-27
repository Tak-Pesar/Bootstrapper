[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / getBotInfo

# bots.getBotInfo

Get localized name, about text and description of a bot (or of the current account, if called by a bot)

```tl
bots.getBotInfo#dcd914fd flags:# bot:flags.0?InputUser lang_code:string = bots.BotInfo;
```

* ID : `#dcd914fd`
* Schema : API , Layer 233
* Added : [Layer 154](../../layer/154/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.getBotInfo/](https://tl.liveproto.dev/method/bots.getBotInfo/)
* Telegram docs : [core.telegram.org/method/bots.getBotInfo](https://core.telegram.org/method/bots.getBotInfo)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Optional `flags.0` | If called by a user, must contain the peer of a bot we own |
| `lang_code` | `string` | Required | Language code, if left empty this method will return the fallback about text and description |

## Result

[`bots.BotInfo`](../../type/bots.BotInfo/README.md)

Constructors that can be returned : [`bots.botInfo`](../../constructor/bots.botInfo/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |
| 400 | `LANG_CODE_INVALID` | The specified language code is invalid |
| 400 | `USER_BOT_INVALID` | User accounts must provide the bot method parameter when calling this method. If there is no such method parameter, this method can only be invoked by bot accounts |

## Related

[`bots.setBotInfo`](../../method/bots.setBotInfo/README.md) , [`bots.getAdminedBots`](../../method/bots.getAdminedBots/README.md) , [`bots.getBotCommands`](../../method/bots.getBotCommands/README.md) , [`bots.getBotRecommendations`](../../method/bots.getBotRecommendations/README.md) , [`bots.getPreviewInfo`](../../method/bots.getPreviewInfo/README.md) , [`bots.getBotMenuButton`](../../method/bots.getBotMenuButton/README.md) , [`bots.getPopularAppBots`](../../method/bots.getPopularAppBots/README.md) , [`bots.createBot`](../../method/bots.createBot/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Changed
* [Layer 154](../../layer/154/README.md) : Added
