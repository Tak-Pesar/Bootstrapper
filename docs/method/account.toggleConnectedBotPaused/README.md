[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / toggleConnectedBotPaused

# account.toggleConnectedBotPaused

Pause or unpause a specific chat, temporarily disconnecting it from all business bots

```tl
account.toggleConnectedBotPaused#646e1097 peer:InputPeer paused:Bool = Bool;
```

* ID : `#646e1097`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.toggleConnectedBotPaused/](https://tl.liveproto.dev/method/account.toggleConnectedBotPaused/)
* Telegram docs : [core.telegram.org/method/account.toggleConnectedBotPaused](https://core.telegram.org/method/account.toggleConnectedBotPaused)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The chat to pause |
| `paused` | [`Bool`](../../type/Bool/README.md) | Required | Whether to pause or unpause the chat |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`account.getConnectedBots`](../../method/account.getConnectedBots/README.md) , [`account.updateConnectedBot`](../../method/account.updateConnectedBot/README.md) , [`account.disablePeerConnectedBot`](../../method/account.disablePeerConnectedBot/README.md) , [`account.confirmBotConnection`](../../method/account.confirmBotConnection/README.md) , [`account.getBotBusinessConnection`](../../method/account.getBotBusinessConnection/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
