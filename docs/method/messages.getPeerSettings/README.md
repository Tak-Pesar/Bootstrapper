[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getPeerSettings

# messages.getPeerSettings

Get peer settings

```tl
messages.getPeerSettings#efd9a6a2 peer:InputPeer = messages.PeerSettings;
```

* ID : `#efd9a6a2`
* Schema : API , Layer 233
* Added : [Layer 49](../../layer/49/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getPeerSettings/](https://tl.liveproto.dev/method/messages.getPeerSettings/)
* Telegram docs : [core.telegram.org/method/messages.getPeerSettings](https://core.telegram.org/method/messages.getPeerSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer |

## Result

[`messages.PeerSettings`](../../type/messages.PeerSettings/README.md)

Constructors that can be returned : [`messages.peerSettings`](../../constructor/messages.peerSettings/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_MONOFORUM_UNSUPPORTED` | Monoforums do not support this feature |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.hidePeerSettingsBar`](../../method/messages.hidePeerSettingsBar/README.md) , [`messages.getPeerDialogs`](../../method/messages.getPeerDialogs/README.md) , [`messages.togglePeerTranslations`](../../method/messages.togglePeerTranslations/README.md) , [`messages.checkHistoryImportPeer`](../../method/messages.checkHistoryImportPeer/README.md) , [`messages.sendBotRequestedPeer`](../../method/messages.sendBotRequestedPeer/README.md)

## Layer history

* [Layer 135](../../layer/135/README.md) : Changed
* [Layer 49](../../layer/49/README.md) : Added
* [Layer 1](../../layer/1/README.md) : Added
