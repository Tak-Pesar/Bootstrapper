[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputPeerChannel

# inputPeerChannel

Defines a channel for further interaction

```tl
inputPeerChannel#27bcbbfc channel_id:long access_hash:long = InputPeer;
```

* ID : `#27bcbbfc`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputPeerChannel/](https://tl.liveproto.dev/constructor/inputPeerChannel/)
* Telegram docs : [core.telegram.org/constructor/inputPeerChannel](https://core.telegram.org/constructor/inputPeerChannel)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel_id` | `long` | Required | Channel identifier |
| `access_hash` | `long` | Required | access\_hash value from the channel constructor |

## Type

[`InputPeer`](../../type/InputPeer/README.md)

Other constructors of this type : [`inputPeerEmpty`](../../constructor/inputPeerEmpty/README.md) , [`inputPeerSelf`](../../constructor/inputPeerSelf/README.md) , [`inputPeerChat`](../../constructor/inputPeerChat/README.md) , [`inputPeerUser`](../../constructor/inputPeerUser/README.md) , [`inputPeerUserFromMessage`](../../constructor/inputPeerUserFromMessage/README.md) , [`inputPeerChannelFromMessage`](../../constructor/inputPeerChannelFromMessage/README.md)

## Related

[`inputPeerChannelFromMessage`](../../constructor/inputPeerChannelFromMessage/README.md) , [`inputChannel`](../../constructor/inputChannel/README.md) , [`peerChannel`](../../constructor/peerChannel/README.md) , [`inputChannelEmpty`](../../constructor/inputChannelEmpty/README.md) , [`inputDialogPeer`](../../constructor/inputDialogPeer/README.md) , [`inputFolderPeer`](../../constructor/inputFolderPeer/README.md) , [`inputNotifyPeer`](../../constructor/inputNotifyPeer/README.md) , [`inputPeerChat`](../../constructor/inputPeerChat/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
