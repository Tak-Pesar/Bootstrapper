[Overview](../../README.md) / [Types](../../types.md) / [help](../../types.md#help) / PeerColors

# help.PeerColors

Contains info about multiple color palettes

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/help.PeerColors/](https://tl.liveproto.dev/type/help.PeerColors/)
* Telegram docs : [core.telegram.org/type/help.PeerColors](https://core.telegram.org/type/help.PeerColors)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`help.peerColorsNotModified`](../../constructor/help.peerColorsNotModified/README.md) | `#2ba1f5ce` | The list of color palettes has not changed |
| [`help.peerColors`](../../constructor/help.peerColors/README.md) | `#00f8ed08` | Contains info about multiple color palettes |

## Signature

```tl
help.peerColorsNotModified#2ba1f5ce = help.PeerColors;
help.peerColors#f8ed08 hash:int colors:Vector<help.PeerColorOption> = help.PeerColors;
```

## Used by

### Returned by 2

[`help.getPeerColors`](../../method/help.getPeerColors/README.md) , [`help.getPeerProfileColors`](../../method/help.getPeerProfileColors/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Added
