[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / hidePeerSettingsBar

# messages.hidePeerSettingsBar

Should be called after the user hides the report spam/add as contact bar of a new chat, effectively prevents the user from executing the actions specified in the action bar

```tl
messages.hidePeerSettingsBar#4facb138 peer:InputPeer = Bool;
```

* ID : `#4facb138`
* Schema : API , Layer 233
* Added : [Layer 102](../../layer/102/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.hidePeerSettingsBar/](https://tl.liveproto.dev/method/messages.hidePeerSettingsBar/)
* Telegram docs : [core.telegram.org/method/messages.hidePeerSettingsBar](https://core.telegram.org/method/messages.hidePeerSettingsBar)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getPeerSettings`](../../method/messages.getPeerSettings/README.md) , [`messages.getPeerDialogs`](../../method/messages.getPeerDialogs/README.md) , [`messages.togglePeerTranslations`](../../method/messages.togglePeerTranslations/README.md) , [`messages.checkHistoryImportPeer`](../../method/messages.checkHistoryImportPeer/README.md) , [`messages.sendBotRequestedPeer`](../../method/messages.sendBotRequestedPeer/README.md)

## Layer history

* [Layer 102](../../layer/102/README.md) : Added
