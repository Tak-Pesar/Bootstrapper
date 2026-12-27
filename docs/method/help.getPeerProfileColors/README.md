[Overview](../../README.md) / [Methods](../../methods.md) / [help](../../methods.md#help) / getPeerProfileColors

# help.getPeerProfileColors

Get the set of accent color palettes that can be used in profile page backgrounds

```tl
help.getPeerProfileColors#abcfa9fd hash:int = help.PeerColors;
```

* ID : `#abcfa9fd`
* Schema : API , Layer 233
* Added : [Layer 167](../../layer/167/README.md)
* LiveProto TL : [tl.liveproto.dev/method/help.getPeerProfileColors/](https://tl.liveproto.dev/method/help.getPeerProfileColors/)
* Telegram docs : [core.telegram.org/method/help.getPeerProfileColors](https://core.telegram.org/method/help.getPeerProfileColors)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `int` | Required | Hash used for caching, for more info click here |

## Result

[`help.PeerColors`](../../type/help.PeerColors/README.md)

Constructors that can be returned : [`help.peerColorsNotModified`](../../constructor/help.peerColorsNotModified/README.md) , [`help.peerColors`](../../constructor/help.peerColors/README.md)

## Related

[`help.getPeerColors`](../../method/help.getPeerColors/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Added
