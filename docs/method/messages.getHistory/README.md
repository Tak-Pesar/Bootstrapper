[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getHistory

# messages.getHistory

Returns the message history in a peer

```tl
messages.getHistory#4423e6c5 peer:InputPeer offset_id:int offset_date:int add_offset:int limit:int max_id:int min_id:int hash:long = messages.Messages;
```

* ID : `#4423e6c5`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getHistory/](https://tl.liveproto.dev/method/messages.getHistory/)
* Telegram docs : [core.telegram.org/method/messages.getHistory](https://core.telegram.org/method/messages.getHistory)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Target peer |
| `offset_id` | `int` | Required | Only return messages starting from the specified message ID |
| `offset_date` | `int` | Required | Only return messages sent before the specified date |
| `add_offset` | `int` | Required | Number of list elements to be skipped, negative values are also accepted |
| `limit` | `int` | Required | Number of results to return |
| `max_id` | `int` | Required | If a positive value was transferred, the method will return only messages with IDs less than max\_id |
| `min_id` | `int` | Required | If a positive value was transferred, the method will return only messages with IDs more than min\_id |
| `hash` | `long` | Required | Result hash |

## Result

[`messages.Messages`](../../type/messages.Messages/README.md)

Constructors that can be returned : [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.messagesNotModified`](../../constructor/messages.messagesNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 406 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 400 | `FROZEN_PARTICIPANT_MISSING` | The current account is frozen, and cannot access the specified peer |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `TAKEOUT_INVALID` | The specified takeout ID is invalid |

## Related

[`messages.getSavedHistory`](../../method/messages.getSavedHistory/README.md) , [`messages.getScheduledHistory`](../../method/messages.getScheduledHistory/README.md) , [`messages.getDefaultHistoryTTL`](../../method/messages.getDefaultHistoryTTL/README.md) , [`messages.getPersonalChannelHistory`](../../method/messages.getPersonalChannelHistory/README.md) , [`messages.deleteHistory`](../../method/messages.deleteHistory/README.md) , [`messages.readHistory`](../../method/messages.readHistory/README.md) , [`messages.checkHistoryImport`](../../method/messages.checkHistoryImport/README.md) , [`messages.deleteSavedHistory`](../../method/messages.deleteSavedHistory/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 72](../../layer/72/README.md) : Changed
* [Layer 46](../../layer/46/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
