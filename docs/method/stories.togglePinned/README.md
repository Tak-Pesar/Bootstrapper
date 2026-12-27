[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / togglePinned

# stories.togglePinned

Pin or unpin one or more stories

```tl
stories.togglePinned#9a75a1ef peer:InputPeer id:Vector<int> pinned:Bool = Vector<int>;
```

* ID : `#9a75a1ef`
* Schema : API , Layer 233
* Added : [Layer 160](../../layer/160/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.togglePinned/](https://tl.liveproto.dev/method/stories.togglePinned/)
* Telegram docs : [core.telegram.org/method/stories.togglePinned](https://core.telegram.org/method/stories.togglePinned)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where to pin or unpin stories |
| `id` | `Vector<int>` | Required | IDs of stories to pin or unpin |
| `pinned` | [`Bool`](../../type/Bool/README.md) | Required | Whether to pin or unpin the stories |

## Result

`Vector<int>`

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`stories.togglePinnedToTop`](../../method/stories.togglePinnedToTop/README.md) , [`stories.getPinnedStories`](../../method/stories.getPinnedStories/README.md)

## Layer history

* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Added
