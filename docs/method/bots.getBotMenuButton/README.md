[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / getBotMenuButton

# bots.getBotMenuButton

Gets the menu button action for a given user or for all users, previously set using [bots.setBotMenuButton](../../method/bots.setBotMenuButton/README.md); users can see this information in the [botInfo](../../constructor/botInfo/README.md) constructor

```tl
bots.getBotMenuButton#9c60eb28 user_id:InputUser = BotMenuButton;
```

* ID : `#9c60eb28`
* Schema : API , Layer 233
* Added : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.getBotMenuButton/](https://tl.liveproto.dev/method/bots.getBotMenuButton/)
* Telegram docs : [core.telegram.org/method/bots.getBotMenuButton](https://core.telegram.org/method/bots.getBotMenuButton)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | User ID or empty for the default menu button |

## Result

[`BotMenuButton`](../../type/BotMenuButton/README.md)

Constructors that can be returned : [`botMenuButtonDefault`](../../constructor/botMenuButtonDefault/README.md) , [`botMenuButtonCommands`](../../constructor/botMenuButtonCommands/README.md) , [`botMenuButton`](../../constructor/botMenuButton/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |

## Related

[`bots.setBotMenuButton`](../../method/bots.setBotMenuButton/README.md) , [`bots.getAdminedBots`](../../method/bots.getAdminedBots/README.md) , [`bots.getBotCommands`](../../method/bots.getBotCommands/README.md) , [`bots.getBotInfo`](../../method/bots.getBotInfo/README.md) , [`bots.getBotRecommendations`](../../method/bots.getBotRecommendations/README.md) , [`bots.getPopularAppBots`](../../method/bots.getPopularAppBots/README.md) , [`bots.getRequestedWebViewButton`](../../method/bots.getRequestedWebViewButton/README.md) , [`bots.createBot`](../../method/bots.createBot/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
