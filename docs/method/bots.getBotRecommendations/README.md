[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / getBotRecommendations

# bots.getBotRecommendations

Obtain a list of similarly themed bots, selected based on similarities in their subscriber bases, see here for more info

```tl
bots.getBotRecommendations#a1b70815 bot:InputUser = users.Users;
```

* ID : `#a1b70815`
* Schema : API , Layer 233
* Added : [Layer 196](../../layer/196/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.getBotRecommendations/](https://tl.liveproto.dev/method/bots.getBotRecommendations/)
* Telegram docs : [core.telegram.org/method/bots.getBotRecommendations](https://core.telegram.org/method/bots.getBotRecommendations)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | The method will return bots related to the passed bot |

## Result

[`users.Users`](../../type/users.Users/README.md)

Constructors that can be returned : [`users.users`](../../constructor/users.users/README.md) , [`users.usersSlice`](../../constructor/users.usersSlice/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |

## Related

[`bots.getAdminedBots`](../../method/bots.getAdminedBots/README.md) , [`bots.getBotCommands`](../../method/bots.getBotCommands/README.md) , [`bots.getBotInfo`](../../method/bots.getBotInfo/README.md) , [`bots.getBotMenuButton`](../../method/bots.getBotMenuButton/README.md) , [`bots.getPopularAppBots`](../../method/bots.getPopularAppBots/README.md) , [`bots.createBot`](../../method/bots.createBot/README.md) , [`bots.exportBotToken`](../../method/bots.exportBotToken/README.md) , [`bots.resetBotCommands`](../../method/bots.resetBotCommands/README.md)

## Layer history

* [Layer 197](../../layer/197/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Added
