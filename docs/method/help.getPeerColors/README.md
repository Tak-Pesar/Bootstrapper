[Overview](../../README.md) / [Methods](../../methods.md) / [help](../../methods.md#help) / getPeerColors

# help.getPeerColors

Get the set of accent color palettes that can be used for message accents

```tl
help.getPeerColors#da80f42f hash:int = help.PeerColors;
```

* ID : `#da80f42f`
* Schema : API , Layer 233
* Added : [Layer 167](../../layer/167/README.md)
* LiveProto TL : [tl.liveproto.dev/method/help.getPeerColors/](https://tl.liveproto.dev/method/help.getPeerColors/)
* Telegram docs : [core.telegram.org/method/help.getPeerColors](https://core.telegram.org/method/help.getPeerColors)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `int` | Required | Hash used for caching, for more info click here |

## Result

[`help.PeerColors`](../../type/help.PeerColors/README.md)

Constructors that can be returned : [`help.peerColorsNotModified`](../../constructor/help.peerColorsNotModified/README.md) , [`help.peerColors`](../../constructor/help.peerColors/README.md)

## Related

[`help.getPeerProfileColors`](../../method/help.getPeerProfileColors/README.md)

## Layer history

* [Layer 167](../../layer/167/README.md) : Added
