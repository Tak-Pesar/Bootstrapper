[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / searchPostsFlood

# searchPostsFlood

Indicates if the specified global post search requires payment

```tl
searchPostsFlood#3e0b5b6a flags:# query_is_free:flags.0?true total_daily:int remains:int wait_till:flags.1?int stars_amount:long = SearchPostsFlood;
```

* ID : `#3e0b5b6a`
* Schema : API , Layer 233
* Added : [Layer 211](../../layer/211/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/searchPostsFlood/](https://tl.liveproto.dev/constructor/searchPostsFlood/)
* Telegram docs : [core.telegram.org/constructor/searchPostsFlood](https://core.telegram.org/constructor/searchPostsFlood)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `query_is_free` | `true` | Flag `flags.0` | The specified query is free (and it will not use up free search slots) |
| `total_daily` | `int` | Required | Total number of daily free search slots |
| `remains` | `int` | Required | Remaining number of free search slots |
| `wait_till` | `int` | Optional `flags.1` | If there are no more search slots, specifies the unixtime when more search slots will be available |
| `stars_amount` | `long` | Required | The number of Telegram Stars to pay for each non-free search |

## Type

[`SearchPostsFlood`](../../type/SearchPostsFlood/README.md)

## Related

[`postAddress`](../../constructor/postAddress/README.md) , [`suggestedPost`](../../constructor/suggestedPost/README.md) , [`profileTabPosts`](../../constructor/profileTabPosts/README.md) , [`mediaAreaChannelPost`](../../constructor/mediaAreaChannelPost/README.md) , [`pageBlockEmbedPost`](../../constructor/pageBlockEmbedPost/README.md) , [`postInteractionCountersMessage`](../../constructor/postInteractionCountersMessage/README.md) , [`postInteractionCountersStory`](../../constructor/postInteractionCountersStory/README.md) , [`inputMediaAreaChannelPost`](../../constructor/inputMediaAreaChannelPost/README.md)

## Layer history

* [Layer 211](../../layer/211/README.md) : Added
