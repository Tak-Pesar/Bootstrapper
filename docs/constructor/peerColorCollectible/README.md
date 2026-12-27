[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / peerColorCollectible

# peerColorCollectible

Represents a color palette associated to a collectible gift , see here for more info

```tl
peerColorCollectible#b9c0639a flags:# collectible_id:long gift_emoji_id:long background_emoji_id:long accent_color:int colors:Vector<int> dark_accent_color:flags.0?int dark_colors:flags.1?Vector<int> = PeerColor;
```

* ID : `#b9c0639a`
* Schema : API , Layer 233
* Added : [Layer 216](../../layer/216/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/peerColorCollectible/](https://tl.liveproto.dev/constructor/peerColorCollectible/)
* Telegram docs : [core.telegram.org/constructor/peerColorCollectible](https://core.telegram.org/constructor/peerColorCollectible)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `collectible_id` | `long` | Required | ID of the collectible gift |
| `gift_emoji_id` | `long` | Required | Custom emoji ID of the collectible gift: a single copy of this custom emoji should be displayed as-is (without recoloring it, unlike for background\_emoji\_id) in the top-right corner of the palette |
| `background_emoji_id` | `long` | Required | Custom emoji ID used to generate the pattern |
| `accent_color` | `int` | Required | Accent color in RGB24 format, used for reply backgrounds and the user's name in messages |
| `colors` | `Vector<int>` | Required | 1-3 RGB24 colors to be used in the reply strip |
| `dark_accent_color` | `int` | Optional `flags.0` | Accent color in RGB24 format, used for reply backgrounds and the user's name in messages in dark mode (fallback to accent\_color if absent) |
| `dark_colors` | `Vector<int>` | Optional `flags.1` | 1-3 RGB24 colors to be used in the reply strip in dark mode (fallback to colors if absent) |

## Type

[`PeerColor`](../../type/PeerColor/README.md)

Other constructors of this type : [`peerColor`](../../constructor/peerColor/README.md) , [`inputPeerColorCollectible`](../../constructor/inputPeerColorCollectible/README.md)

## Related

[`inputPeerColorCollectible`](../../constructor/inputPeerColorCollectible/README.md) , [`peerColor`](../../constructor/peerColor/README.md) , [`channelAdminLogEventActionChangePeerColor`](../../constructor/channelAdminLogEventActionChangePeerColor/README.md) , [`channelAdminLogEventActionChangeProfilePeerColor`](../../constructor/channelAdminLogEventActionChangeProfilePeerColor/README.md) , [`communityPeer`](../../constructor/communityPeer/README.md) , [`dialogPeer`](../../constructor/dialogPeer/README.md) , [`folderPeer`](../../constructor/folderPeer/README.md) , [`notifyPeer`](../../constructor/notifyPeer/README.md)

## Layer history

* [Layer 216](../../layer/216/README.md) : Added
