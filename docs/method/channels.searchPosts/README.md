[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / searchPosts

# channels.searchPosts

Globally search for posts from public channels (including those we aren't a member of) containing either a specific hashtag, or a full text query

```tl
channels.searchPosts#f2c4f24d flags:# hashtag:flags.0?string query:flags.1?string offset_rate:int offset_peer:InputPeer offset_id:int limit:int allow_paid_stars:flags.2?long = messages.Messages;
```

* ID : `#f2c4f24d`
* Schema : API , Layer 233
* Added : [Layer 180](../../layer/180/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.searchPosts/](https://tl.liveproto.dev/method/channels.searchPosts/)
* Telegram docs : [core.telegram.org/method/channels.searchPosts](https://core.telegram.org/method/channels.searchPosts)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `hashtag` | `string` | Optional `flags.0` | The hashtag to search, without the \# character |
| `query` | `string` | Optional `flags.1` | The full text query: each user has a limited amount of free full text search slots, after which payment is required, see here for more info on the full flow |
| `offset_rate` | `int` | Required | Initially 0, then set to the next\_rate parameter of [messages.messagesSlice](../../constructor/messages.messagesSlice/README.md), or if that is absent, the date of the last returned message |
| `offset_peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Offsets for pagination, for more info click here |
| `offset_id` | `int` | Required | Offsets for pagination, for more info click here |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |
| `allow_paid_stars` | `long` | Optional `flags.2` | For full text post searches (query), allows payment of the specified amount of Stars for the search, see here for more info on the full flow |

## Result

[`messages.Messages`](../../type/messages.Messages/README.md)

Constructors that can be returned : [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.messagesNotModified`](../../constructor/messages.messagesNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 420 | `FROZEN_METHOD_INVALID` | The current account is frozen, and thus cannot execute the specified action |
| 400 | `OFFSET_PEER_ID_INVALID` | The provided offset peer is invalid |
| 403 | `PREMIUM_ACCOUNT_REQUIRED` | A premium account is required to execute this action |

## Related

[`channels.checkSearchPostsFlood`](../../method/channels.checkSearchPostsFlood/README.md)

## Layer history

* [Layer 211](../../layer/211/README.md) : Changed
* [Layer 180](../../layer/180/README.md) : Added
