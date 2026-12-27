[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / setBotBroadcastDefaultAdminRights

# bots.setBotBroadcastDefaultAdminRights

Set the default suggested admin rights for bots being added as admins to channels, see here for more info on how to handle them

```tl
bots.setBotBroadcastDefaultAdminRights#788464e1 admin_rights:ChatAdminRights = Bool;
```

* ID : `#788464e1`
* Schema : API , Layer 233
* Added : [Layer 140](../../layer/140/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.setBotBroadcastDefaultAdminRights/](https://tl.liveproto.dev/method/bots.setBotBroadcastDefaultAdminRights/)
* Telegram docs : [core.telegram.org/method/bots.setBotBroadcastDefaultAdminRights](https://core.telegram.org/method/bots.setBotBroadcastDefaultAdminRights)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `admin_rights` | [`ChatAdminRights`](../../type/ChatAdminRights/README.md) | Required | Admin rights |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `RIGHTS_NOT_MODIFIED` | The new admin rights are equal to the old rights, no change was made |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |

## Related

[`bots.setBotGroupDefaultAdminRights`](../../method/bots.setBotGroupDefaultAdminRights/README.md) , [`bots.setBotCommands`](../../method/bots.setBotCommands/README.md) , [`bots.setBotInfo`](../../method/bots.setBotInfo/README.md) , [`bots.setBotMenuButton`](../../method/bots.setBotMenuButton/README.md) , [`bots.createBot`](../../method/bots.createBot/README.md) , [`bots.exportBotToken`](../../method/bots.exportBotToken/README.md) , [`bots.getAdminedBots`](../../method/bots.getAdminedBots/README.md) , [`bots.getBotCommands`](../../method/bots.getBotCommands/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
