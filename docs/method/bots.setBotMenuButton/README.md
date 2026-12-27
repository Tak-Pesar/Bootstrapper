[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / setBotMenuButton

# bots.setBotMenuButton

Sets the menu button action for a given user or for all users

```tl
bots.setBotMenuButton#4504d54f user_id:InputUser button:BotMenuButton = Bool;
```

* ID : `#4504d54f`
* Schema : API , Layer 233
* Added : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.setBotMenuButton/](https://tl.liveproto.dev/method/bots.setBotMenuButton/)
* Telegram docs : [core.telegram.org/method/bots.setBotMenuButton](https://core.telegram.org/method/bots.setBotMenuButton)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | User ID |
| `button` | [`BotMenuButton`](../../type/BotMenuButton/README.md) | Required | Bot menu button action |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BUTTON_INVALID` | The specified button is invalid |
| 400 | `BUTTON_TEXT_INVALID` | The specified button text is invalid |
| 400 | `BUTTON_URL_INVALID` | Button URL invalid |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |

## Related

[`bots.getBotMenuButton`](../../method/bots.getBotMenuButton/README.md) , [`bots.setBotCommands`](../../method/bots.setBotCommands/README.md) , [`bots.setBotInfo`](../../method/bots.setBotInfo/README.md) , [`bots.createBot`](../../method/bots.createBot/README.md) , [`bots.setBotBroadcastDefaultAdminRights`](../../method/bots.setBotBroadcastDefaultAdminRights/README.md) , [`bots.setBotGroupDefaultAdminRights`](../../method/bots.setBotGroupDefaultAdminRights/README.md) , [`bots.exportBotToken`](../../method/bots.exportBotToken/README.md) , [`bots.getAdminedBots`](../../method/bots.getAdminedBots/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
