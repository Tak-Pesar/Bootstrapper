[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / search

# messages.search

Search for messages

```tl
messages.search#29ee847a flags:# peer:InputPeer q:string from_id:flags.0?InputPeer saved_peer_id:flags.2?InputPeer saved_reaction:flags.3?Vector<Reaction> top_msg_id:flags.1?int filter:MessagesFilter min_date:int max_date:int offset_id:int add_offset:int limit:int max_id:int min_id:int hash:long = messages.Messages;
```

* ID : `#29ee847a`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.search/](https://tl.liveproto.dev/method/messages.search/)
* Telegram docs : [core.telegram.org/method/messages.search](https://core.telegram.org/method/messages.search)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | User or chat, histories with which are searched, or ([inputPeerEmpty](../../constructor/inputPeerEmpty/README.md)) constructor to search in all private chats and normal groups (not channels) . Use [messages.searchGlobal](../../method/messages.searchGlobal/README.md) to search globally in all chats, groups, supergroups and channels |
| `q` | `string` | Required | Text search request |
| `from_id` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.0` | Only return messages sent by the specified user ID |
| `saved_peer_id` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.2` | Search within the saved message dialog with this ID |
| `saved_reaction` | `Vector<`[`Reaction`](../../type/Reaction/README.md)`>` | Optional `flags.3` | You may search for saved messages tagged with one or more reactions using this flag |
| `top_msg_id` | `int` | Optional `flags.1` | Thread ID |
| `filter` | [`MessagesFilter`](../../type/MessagesFilter/README.md) | Required | Filter to return only specified message types |
| `min_date` | `int` | Required | If a positive value was transferred, only messages with a sending date bigger than the transferred one will be returned |
| `max_date` | `int` | Required | If a positive value was transferred, only messages with a sending date smaller than the transferred one will be returned |
| `offset_id` | `int` | Required | Only return messages starting from the specified message ID |
| `add_offset` | `int` | Required | Additional offset |
| `limit` | `int` | Required | Number of results to return, can be 0 to only return the message counter |
| `max_id` | `int` | Required | Maximum message ID to return |
| `min_id` | `int` | Required | Minimum message ID to return |
| `hash` | `long` | Required | Hash |

## Result

[`messages.Messages`](../../type/messages.Messages/README.md)

Constructors that can be returned : [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.messagesNotModified`](../../constructor/messages.messagesNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 403 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `FROM_PEER_INVALID` | The specified from\_id is invalid |
| 400 | `INPUT_FILTER_INVALID` | The specified filter is invalid |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `PEER_ID_NOT_SUPPORTED` | The provided peer ID is not supported |
| 400 | `SEARCH_QUERY_EMPTY` | The search query is empty |
| 400 | `TAKEOUT_INVALID` | The specified takeout ID is invalid |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Layer history

* [Layer 171](../../layer/171/README.md) : Changed
* [Layer 170](../../layer/170/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 120](../../layer/120/README.md) : Changed
* [Layer 119](../../layer/119/README.md) : Changed
* [Layer 76](../../layer/76/README.md) : Changed
* [Layer 71](../../layer/71/README.md) : Changed
* [Layer 68](../../layer/68/README.md) : Changed
* [Layer 53](../../layer/53/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
