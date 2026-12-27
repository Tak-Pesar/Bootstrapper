[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / searchGlobal

# messages.searchGlobal

Search for messages and peers globally

```tl
messages.searchGlobal#6126a43c flags:# broadcasts_only:flags.1?true groups_only:flags.2?true users_only:flags.3?true folder_id:flags.0?int community:flags.4?InputChannel q:string filter:MessagesFilter min_date:int max_date:int offset_rate:int offset_peer:InputPeer offset_id:int limit:int = messages.Messages;
```

* ID : `#6126a43c`
* Schema : API , Layer 233
* Added : [Layer 41](../../layer/41/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.searchGlobal/](https://tl.liveproto.dev/method/messages.searchGlobal/)
* Telegram docs : [core.telegram.org/method/messages.searchGlobal](https://core.telegram.org/method/messages.searchGlobal)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `broadcasts_only` | `true` | Flag `flags.1` | If set, only returns results from channels (used in the global channel search tab ) |
| `groups_only` | `true` | Flag `flags.2` | Whether to search only in groups |
| `users_only` | `true` | Flag `flags.3` | Whether to search only in private chats |
| `folder_id` | `int` | Optional `flags.0` | Peer folder ID, for more info click here |
| `community` | [`InputChannel`](../../type/InputChannel/README.md) | Optional `flags.4` |  |
| `q` | `string` | Required | Query |
| `filter` | [`MessagesFilter`](../../type/MessagesFilter/README.md) | Required | Global search filter |
| `min_date` | `int` | Required | If a positive value was specified, the method will return only messages with date bigger than min\_date |
| `max_date` | `int` | Required | If a positive value was transferred, the method will return only messages with date smaller than max\_date |
| `offset_rate` | `int` | Required | Initially 0, then set to the next\_rate parameter of [messages.messagesSlice](../../constructor/messages.messagesSlice/README.md), or if that is absent, the date of the last returned message |
| `offset_peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Offsets for pagination, for more info click here |
| `offset_id` | `int` | Required | Offsets for pagination, for more info click here |
| `limit` | `int` | Required | Offsets for pagination, for more info click here |

## Result

[`messages.Messages`](../../type/messages.Messages/README.md)

Constructors that can be returned : [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.messagesNotModified`](../../constructor/messages.messagesNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `FOLDER_ID_INVALID` | Invalid folder ID |
| 400 | `INPUT_FILTER_INVALID` | The specified filter is invalid |
| 400 | `SEARCH_QUERY_EMPTY` | The search query is empty |

## Layer history

* [Layer 228](../../layer/228/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 178](../../layer/178/README.md) : Changed
* [Layer 119](../../layer/119/README.md) : Changed
* [Layer 102](../../layer/102/README.md) : Changed
* [Layer 100](../../layer/100/README.md) : Changed
* [Layer 41](../../layer/41/README.md) : Added
