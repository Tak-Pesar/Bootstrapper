[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / maskCoords

# maskCoords

Position on a photo where a mask should be placed when attaching stickers to media

```tl
maskCoords#aed6dbb2 n:int x:double y:double zoom:double = MaskCoords;
```

* ID : `#aed6dbb2`
* Schema : API , Layer 233
* Added : [Layer 56](../../layer/56/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/maskCoords/](https://tl.liveproto.dev/constructor/maskCoords/)
* Telegram docs : [core.telegram.org/constructor/maskCoords](https://core.telegram.org/constructor/maskCoords)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `n` | `int` | Required | Part of the face, relative to which the mask should be placed |
| `x` | `double` | Required | Shift by X-axis measured in widths of the mask scaled to the face size, from left to right. (For example, -1.0 will place the mask just to the left of the default mask position) |
| `y` | `double` | Required | Shift by Y-axis measured in widths of the mask scaled to the face size, from left to right. (For example, -1.0 will place the mask just below the default mask position) |
| `zoom` | `double` | Required | Mask scaling coefficient. (For example, 2.0 means a doubled size) |

## Type

[`MaskCoords`](../../type/MaskCoords/README.md)

## Layer history

* [Layer 56](../../layer/56/README.md) : Added
