[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getSavedHistory

# messages.getSavedHistory

Fetch saved messages forwarded from a specific peer, or fetch messages from a monoforum topic

```tl
messages.getSavedHistory#998ab009 flags:# parent_peer:flags.0?InputPeer peer:InputPeer offset_id:int offset_date:int add_offset:int limit:int max_id:int min_id:int hash:long = messages.Messages;
```

* ID : `#998ab009`
* Schema : API , Layer 233
* Added : [Layer 170](../../layer/170/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getSavedHistory/](https://tl.liveproto.dev/method/messages.getSavedHistory/)
* Telegram docs : [core.telegram.org/method/messages.getSavedHistory](https://core.telegram.org/method/messages.getSavedHistory)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `parent_peer` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.0` | If set, fetches messages from the specified monoforum, otherwise fetches from saved messages |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Target peer (or topic) |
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
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `PARENT_PEER_INVALID` | The specified parent\_peer is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.deleteSavedHistory`](../../method/messages.deleteSavedHistory/README.md) , [`messages.readSavedHistory`](../../method/messages.readSavedHistory/README.md) , [`messages.getHistory`](../../method/messages.getHistory/README.md) , [`messages.getSavedDialogs`](../../method/messages.getSavedDialogs/README.md) , [`messages.getSavedGifs`](../../method/messages.getSavedGifs/README.md) , [`messages.getScheduledHistory`](../../method/messages.getScheduledHistory/README.md) , [`messages.getDefaultHistoryTTL`](../../method/messages.getDefaultHistoryTTL/README.md) , [`messages.getPersonalChannelHistory`](../../method/messages.getPersonalChannelHistory/README.md)

## Layer history

* [Layer 204](../../layer/204/README.md) : Changed
* [Layer 170](../../layer/170/README.md) : Added
