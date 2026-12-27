[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / peerColor

# peerColor

Represents a color palette

```tl
peerColor#b54b5acf flags:# color:flags.0?int background_emoji_id:flags.1?long = PeerColor;
```

* ID : `#b54b5acf`
* Schema : API , Layer 233
* Added : [Layer 167](../../layer/167/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/peerColor/](https://tl.liveproto.dev/constructor/peerColor/)
* Telegram docs : [core.telegram.org/constructor/peerColor](https://core.telegram.org/constructor/peerColor)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `color` | `int` | Optional `flags.0` | Color palette ID, see here for more info; if not set, the default palette should be used |
| `background_emoji_id` | `long` | Optional `flags.1` | Optional custom emoji ID used to generate the pattern |

## Type

[`PeerColor`](../../type/PeerColor/README.md)

Other constructors of this type : [`peerColorCollectible`](../../constructor/peerColorCollectible/README.md) , [`inputPeerColorCollectible`](../../constructor/inputPeerColorCollectible/README.md)

## Related

[`peerColorCollectible`](../../constructor/peerColorCollectible/README.md) , [`inputPeerColorCollectible`](../../constructor/inputPeerColorCollectible/README.md) , [`channelAdminLogEventActionChangePeerColor`](../../constructor/channelAdminLogEventActionChangePeerColor/README.md) , [`channelAdminLogEventActionChangeProfilePeerColor`](../../constructor/channelAdminLogEventActionChangeProfilePeerColor/README.md) , [`communityPeer`](../../constructor/communityPeer/README.md) , [`dialogPeer`](../../constructor/dialogPeer/README.md) , [`folderPeer`](../../constructor/folderPeer/README.md) , [`notifyPeer`](../../constructor/notifyPeer/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Added
