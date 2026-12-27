[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputPeerUser

# inputPeerUser

Defines a user for further interaction

```tl
inputPeerUser#dde8a54c user_id:long access_hash:long = InputPeer;
```

* ID : `#dde8a54c`
* Schema : API , Layer 233
* Added : [Layer 33](../../layer/33/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputPeerUser/](https://tl.liveproto.dev/constructor/inputPeerUser/)
* Telegram docs : [core.telegram.org/constructor/inputPeerUser](https://core.telegram.org/constructor/inputPeerUser)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `user_id` | `long` | Required | User identifier |
| `access_hash` | `long` | Required | access\_hash value from the user constructor |

## Type

[`InputPeer`](../../type/InputPeer/README.md)

Other constructors of this type : [`inputPeerEmpty`](../../constructor/inputPeerEmpty/README.md) , [`inputPeerSelf`](../../constructor/inputPeerSelf/README.md) , [`inputPeerChat`](../../constructor/inputPeerChat/README.md) , [`inputPeerChannel`](../../constructor/inputPeerChannel/README.md) , [`inputPeerUserFromMessage`](../../constructor/inputPeerUserFromMessage/README.md) , [`inputPeerChannelFromMessage`](../../constructor/inputPeerChannelFromMessage/README.md)

## Related

[`inputPeerUserFromMessage`](../../constructor/inputPeerUserFromMessage/README.md) , [`inputUser`](../../constructor/inputUser/README.md) , [`peerUser`](../../constructor/peerUser/README.md) , [`inputDialogPeer`](../../constructor/inputDialogPeer/README.md) , [`inputFolderPeer`](../../constructor/inputFolderPeer/README.md) , [`inputNotifyPeer`](../../constructor/inputNotifyPeer/README.md) , [`inputNotifyUsers`](../../constructor/inputNotifyUsers/README.md) , [`inputPeerChannel`](../../constructor/inputPeerChannel/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 33](../../layer/33/README.md) : Added
