[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / togglePeerTranslations

# messages.togglePeerTranslations

Show or hide the real-time chat translation popup for a certain chat

```tl
messages.togglePeerTranslations#e47cb579 flags:# disabled:flags.0?true peer:InputPeer = Bool;
```

* ID : `#e47cb579`
* Schema : API , Layer 233
* Added : [Layer 152](../../layer/152/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.togglePeerTranslations/](https://tl.liveproto.dev/method/messages.togglePeerTranslations/)
* Telegram docs : [core.telegram.org/method/messages.togglePeerTranslations](https://core.telegram.org/method/messages.togglePeerTranslations)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `disabled` | `true` | Flag `flags.0` | Whether to disable or enable the real-time chat translation popup |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getPeerDialogs`](../../method/messages.getPeerDialogs/README.md) , [`messages.getPeerSettings`](../../method/messages.getPeerSettings/README.md) , [`messages.checkHistoryImportPeer`](../../method/messages.checkHistoryImportPeer/README.md) , [`messages.hidePeerSettingsBar`](../../method/messages.hidePeerSettingsBar/README.md) , [`messages.sendBotRequestedPeer`](../../method/messages.sendBotRequestedPeer/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Added
