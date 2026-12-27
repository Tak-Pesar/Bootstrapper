[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / disablePeerConnectedBot

# account.disablePeerConnectedBot

Permanently disconnect a specific chat from all business bots (equivalent to specifying it in recipients.exclude\_users during initial configuration with [account.updateConnectedBot](../../method/account.updateConnectedBot/README.md) ); to reconnect of a chat disconnected using this method the user must reconnect the entire bot by invoking [account.updateConnectedBot](../../method/account.updateConnectedBot/README.md)

```tl
account.disablePeerConnectedBot#5e437ed9 peer:InputPeer = Bool;
```

* ID : `#5e437ed9`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.disablePeerConnectedBot/](https://tl.liveproto.dev/method/account.disablePeerConnectedBot/)
* Telegram docs : [core.telegram.org/method/account.disablePeerConnectedBot](https://core.telegram.org/method/account.disablePeerConnectedBot)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The chat to disconnect |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_ALREADY_DISABLED` | The connected business bot was already disabled for the specified peer |
| 400 | `BOT_NOT_CONNECTED_YET` | No business bot is connected to the currently logged in user |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`account.getConnectedBots`](../../method/account.getConnectedBots/README.md) , [`account.updateConnectedBot`](../../method/account.updateConnectedBot/README.md) , [`account.toggleConnectedBotPaused`](../../method/account.toggleConnectedBotPaused/README.md) , [`account.reportPeer`](../../method/account.reportPeer/README.md) , [`account.confirmBotConnection`](../../method/account.confirmBotConnection/README.md) , [`account.getBotBusinessConnection`](../../method/account.getBotBusinessConnection/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
