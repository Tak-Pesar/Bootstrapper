[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / checkSearchPostsFlood

# channels.checkSearchPostsFlood

Check if the specified global post search requires payment

```tl
channels.checkSearchPostsFlood#22567115 flags:# query:flags.0?string = SearchPostsFlood;
```

* ID : `#22567115`
* Schema : API , Layer 233
* Added : [Layer 211](../../layer/211/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.checkSearchPostsFlood/](https://tl.liveproto.dev/method/channels.checkSearchPostsFlood/)
* Telegram docs : [core.telegram.org/method/channels.checkSearchPostsFlood](https://core.telegram.org/method/channels.checkSearchPostsFlood)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `query` | `string` | Optional `flags.0` | The query |

## Result

[`SearchPostsFlood`](../../type/SearchPostsFlood/README.md)

Constructors that can be returned : [`searchPostsFlood`](../../constructor/searchPostsFlood/README.md)

## Related

[`channels.searchPosts`](../../method/channels.searchPosts/README.md)

## Layer history

* [Layer 211](../../layer/211/README.md) : Added
