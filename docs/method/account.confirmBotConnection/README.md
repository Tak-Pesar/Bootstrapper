[Overview](../../README.md) / [Methods](../../methods.md) / [account](../../methods.md#account) / confirmBotConnection

# account.confirmBotConnection

```tl
account.confirmBotConnection#67ed1f68 bot_id:InputUser = Bool;
```

* ID : `#67ed1f68`
* Schema : API , Layer 233
* Added : [Layer 226](../../layer/226/README.md)
* LiveProto TL : [tl.liveproto.dev/method/account.confirmBotConnection/](https://tl.liveproto.dev/method/account.confirmBotConnection/)
* Telegram docs : [core.telegram.org/method/account.confirmBotConnection](https://core.telegram.org/method/account.confirmBotConnection)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot_id` | [`InputUser`](../../type/InputUser/README.md) | Required |  |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`account.getBotBusinessConnection`](../../method/account.getBotBusinessConnection/README.md) , [`account.getConnectedBots`](../../method/account.getConnectedBots/README.md) , [`account.updateConnectedBot`](../../method/account.updateConnectedBot/README.md) , [`account.disablePeerConnectedBot`](../../method/account.disablePeerConnectedBot/README.md) , [`account.toggleConnectedBotPaused`](../../method/account.toggleConnectedBotPaused/README.md)

## Layer history

* [Layer 226](../../layer/226/README.md) : Added
