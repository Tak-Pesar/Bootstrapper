[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / getPopularAppBots

# bots.getPopularAppBots

Fetch popular Main Mini Apps, to be used in the apps tab of global search

```tl
bots.getPopularAppBots#c2510192 offset:string limit:int = bots.PopularAppBots;
```

* ID : `#c2510192`
* Schema : API , Layer 233
* Added : [Layer 185](../../layer/185/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.getPopularAppBots/](https://tl.liveproto.dev/method/bots.getPopularAppBots/)
* Telegram docs : [core.telegram.org/method/bots.getPopularAppBots](https://core.telegram.org/method/bots.getPopularAppBots)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `offset` | `string` | Required | Offset for pagination, initially an empty string, then re-use the next\_offset returned by the previous query |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |

## Result

[`bots.PopularAppBots`](../../type/bots.PopularAppBots/README.md)

Constructors that can be returned : [`bots.popularAppBots`](../../constructor/bots.popularAppBots/README.md)

## Related

[`bots.getAdminedBots`](../../method/bots.getAdminedBots/README.md) , [`bots.getBotCommands`](../../method/bots.getBotCommands/README.md) , [`bots.getBotInfo`](../../method/bots.getBotInfo/README.md) , [`bots.getBotRecommendations`](../../method/bots.getBotRecommendations/README.md) , [`bots.getBotMenuButton`](../../method/bots.getBotMenuButton/README.md) , [`bots.createBot`](../../method/bots.createBot/README.md) , [`bots.exportBotToken`](../../method/bots.exportBotToken/README.md) , [`bots.resetBotCommands`](../../method/bots.resetBotCommands/README.md)

## Layer history

* [Layer 185](../../layer/185/README.md) : Added
