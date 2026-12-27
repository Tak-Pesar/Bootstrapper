[Overview](../../README.md) / [Types](../../types.md) / [help](../../types.md#help) / PeerColorOption

# help.PeerColorOption

Contains info about a color palette

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/help.PeerColorOption/](https://tl.liveproto.dev/type/help.PeerColorOption/)
* Telegram docs : [core.telegram.org/type/help.PeerColorOption](https://core.telegram.org/type/help.PeerColorOption)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`help.peerColorOption`](../../constructor/help.peerColorOption/README.md) | `#adec6ebe` | Contains info about a color palette |

## Signature

```tl
help.peerColorOption#adec6ebe flags:# hidden:flags.0?true color_id:int colors:flags.1?help.PeerColorSet dark_colors:flags.2?help.PeerColorSet channel_min_level:flags.3?int group_min_level:flags.4?int = help.PeerColorOption;
```

## Used by

### Contained in 1

[`help.peerColors`](../../constructor/help.peerColors/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Added
