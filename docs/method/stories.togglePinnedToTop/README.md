[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / togglePinnedToTop

# stories.togglePinnedToTop

Pin some stories to the top of the profile, see here for more info

```tl
stories.togglePinnedToTop#b297e9b peer:InputPeer id:Vector<int> = Bool;
```

* ID : `#0b297e9b`
* Schema : API , Layer 233
* Added : [Layer 178](../../layer/178/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.togglePinnedToTop/](https://tl.liveproto.dev/method/stories.togglePinnedToTop/)
* Telegram docs : [core.telegram.org/method/stories.togglePinnedToTop](https://core.telegram.org/method/stories.togglePinnedToTop)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where to pin stories |
| `id` | `Vector<int>` | Required | IDs of the stories to pin (max stories\_pinned\_to\_top\_count\_max) |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `STORY_ID_INVALID` | The specified story ID is invalid |

## Related

[`stories.togglePinned`](../../method/stories.togglePinned/README.md) , [`stories.getPinnedStories`](../../method/stories.getPinnedStories/README.md)

## Layer history

* [Layer 178](../../layer/178/README.md) : Added
