[Overview](../../README.md) / [Types](../../types.md) / [help](../../types.md#help) / PeerColorSet

# help.PeerColorSet

Contains info about a color palette

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/help.PeerColorSet/](https://tl.liveproto.dev/type/help.PeerColorSet/)
* Telegram docs : [core.telegram.org/type/help.PeerColorSet](https://core.telegram.org/type/help.PeerColorSet)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`help.peerColorSet`](../../constructor/help.peerColorSet/README.md) | `#26219a58` | Represents a color palette that can be used in message accents |
| [`help.peerColorProfileSet`](../../constructor/help.peerColorProfileSet/README.md) | `#767d61eb` | Represents a color palette that can be used in profile pages |

## Signature

```tl
help.peerColorSet#26219a58 colors:Vector<int> = help.PeerColorSet;
help.peerColorProfileSet#767d61eb palette_colors:Vector<int> bg_colors:Vector<int> story_colors:Vector<int> = help.PeerColorSet;
```

## Used by

### Contained in 1

[`help.peerColorOption`](../../constructor/help.peerColorOption/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Added
