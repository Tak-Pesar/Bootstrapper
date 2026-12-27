[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / suggestedPost

# suggestedPost

Contains info about a suggested post

```tl
suggestedPost#e8e37e5 flags:# accepted:flags.1?true rejected:flags.2?true price:flags.3?StarsAmount schedule_date:flags.0?int = SuggestedPost;
```

* ID : `#0e8e37e5`
* Schema : API , Layer 233
* Added : [Layer 206](../../layer/206/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/suggestedPost/](https://tl.liveproto.dev/constructor/suggestedPost/)
* Telegram docs : [core.telegram.org/constructor/suggestedPost](https://core.telegram.org/constructor/suggestedPost)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `accepted` | `true` | Flag `flags.1` | Whether the suggested post was accepted |
| `rejected` | `true` | Flag `flags.2` | Whether the suggested post was rejected |
| `price` | [`StarsAmount`](../../type/StarsAmount/README.md) | Optional `flags.3` | Price of the suggested post |
| `schedule_date` | `int` | Optional `flags.0` | Scheduling date |

## Type

[`SuggestedPost`](../../type/SuggestedPost/README.md)

## Related

[`messageActionSuggestedPostApproval`](../../constructor/messageActionSuggestedPostApproval/README.md) , [`messageActionSuggestedPostRefund`](../../constructor/messageActionSuggestedPostRefund/README.md) , [`messageActionSuggestedPostSuccess`](../../constructor/messageActionSuggestedPostSuccess/README.md) , [`postAddress`](../../constructor/postAddress/README.md) , [`dialogFilterSuggested`](../../constructor/dialogFilterSuggested/README.md) , [`profileTabPosts`](../../constructor/profileTabPosts/README.md) , [`searchPostsFlood`](../../constructor/searchPostsFlood/README.md) , [`mediaAreaChannelPost`](../../constructor/mediaAreaChannelPost/README.md)

## Layer history

* [Layer 206](../../layer/206/README.md) : Added
