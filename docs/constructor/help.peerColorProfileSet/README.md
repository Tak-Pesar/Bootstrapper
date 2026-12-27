[Overview](../../README.md) / [Constructors](../../constructors.md) / [help](../../constructors.md#help) / peerColorProfileSet

# help.peerColorProfileSet

Represents a color palette that can be used in profile pages

```tl
help.peerColorProfileSet#767d61eb palette_colors:Vector<int> bg_colors:Vector<int> story_colors:Vector<int> = help.PeerColorSet;
```

* ID : `#767d61eb`
* Schema : API , Layer 233
* Added : [Layer 167](../../layer/167/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/help.peerColorProfileSet/](https://tl.liveproto.dev/constructor/help.peerColorProfileSet/)
* Telegram docs : [core.telegram.org/constructor/help.peerColorProfileSet](https://core.telegram.org/constructor/help.peerColorProfileSet)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `palette_colors` | `Vector<int>` | Required | A list of 1-2 colors in RGB format, shown in the color palette settings to describe the current palette |
| `bg_colors` | `Vector<int>` | Required | A list of 1-2 colors in RGB format describing the colors used to generate the actual background used in the profile page |
| `story_colors` | `Vector<int>` | Required | A list of 2 colors in RGB format describing the colors of the gradient used for the unread active story indicator around the profile photo |

## Type

[`help.PeerColorSet`](../../type/help.PeerColorSet/README.md)

Other constructors of this type : [`help.peerColorSet`](../../constructor/help.peerColorSet/README.md)

## Related

[`help.peerColorSet`](../../constructor/help.peerColorSet/README.md) , [`help.peerColors`](../../constructor/help.peerColors/README.md) , [`help.peerColorOption`](../../constructor/help.peerColorOption/README.md) , [`help.peerColorsNotModified`](../../constructor/help.peerColorsNotModified/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Added
