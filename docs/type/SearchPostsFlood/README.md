[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / SearchPostsFlood

# SearchPostsFlood

Indicates if the specified global post search requires payment

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/SearchPostsFlood/](https://tl.liveproto.dev/type/SearchPostsFlood/)
* Telegram docs : [core.telegram.org/type/SearchPostsFlood](https://core.telegram.org/type/SearchPostsFlood)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`searchPostsFlood`](../../constructor/searchPostsFlood/README.md) | `#3e0b5b6a` | Indicates if the specified global post search requires payment |

## Signature

```tl
searchPostsFlood#3e0b5b6a flags:# query_is_free:flags.0?true total_daily:int remains:int wait_till:flags.1?int stars_amount:long = SearchPostsFlood;
```

## Used by

### Returned by 1

[`channels.checkSearchPostsFlood`](../../method/channels.checkSearchPostsFlood/README.md)

### Contained in 1

[`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md)

## Layer history

* [Layer 211](../../layer/211/README.md) : Added
