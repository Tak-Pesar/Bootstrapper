[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PeerColor

# PeerColor

Represents a color palette

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PeerColor/](https://tl.liveproto.dev/type/PeerColor/)
* Telegram docs : [core.telegram.org/type/PeerColor](https://core.telegram.org/type/PeerColor)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`peerColor`](../../constructor/peerColor/README.md) | `#b54b5acf` | Represents a color palette |
| [`peerColorCollectible`](../../constructor/peerColorCollectible/README.md) | `#b9c0639a` | Represents a color palette associated to a collectible gift , see here for more info |
| [`inputPeerColorCollectible`](../../constructor/inputPeerColorCollectible/README.md) | `#b8ea86a9` | Represents a color palette associated to a collectible gift , see here for more info |

## Signature

```tl
peerColor#b54b5acf flags:# color:flags.0?int background_emoji_id:flags.1?long = PeerColor;
peerColorCollectible#b9c0639a flags:# collectible_id:long gift_emoji_id:long background_emoji_id:long accent_color:int colors:Vector<int> dark_accent_color:flags.0?int dark_colors:flags.1?Vector<int> = PeerColor;
inputPeerColorCollectible#b8ea86a9 collectible_id:long = PeerColor;
```

## Used by

### Accepted by 1

[`account.updateColor`](../../method/account.updateColor/README.md)

### Contained in 6

[`channel`](../../constructor/channel/README.md) , [`channelAdminLogEventActionChangePeerColor`](../../constructor/channelAdminLogEventActionChangePeerColor/README.md) , [`channelAdminLogEventActionChangeProfilePeerColor`](../../constructor/channelAdminLogEventActionChangeProfilePeerColor/README.md) , [`sponsoredMessage`](../../constructor/sponsoredMessage/README.md) , [`starGiftUnique`](../../constructor/starGiftUnique/README.md) , [`user`](../../constructor/user/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Added
