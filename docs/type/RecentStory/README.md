[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / RecentStory

# RecentStory

Summary of a peer's active stories

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/RecentStory/](https://tl.liveproto.dev/type/RecentStory/)
* Telegram docs : [core.telegram.org/type/RecentStory](https://core.telegram.org/type/RecentStory)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`recentStory`](../../constructor/recentStory/README.md) | `#711d692d` | Summary of a peer's active stories , embedded in user.stories\_max\_id and channel.stories\_max\_id and returned by stories.getPeerMaxIDs |

## Signature

```tl
recentStory#711d692d flags:# live:flags.0?true max_id:flags.1?int = RecentStory;
```

## Used by

### Returned by 1

[`stories.getPeerMaxIDs`](../../method/stories.getPeerMaxIDs/README.md)

### Contained in 2

[`channel`](../../constructor/channel/README.md) , [`user`](../../constructor/user/README.md)

## Layer history

* [Layer 217](../../layer/217/README.md) : Added
