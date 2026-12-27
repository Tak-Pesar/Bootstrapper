[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getScheduledHistory

# messages.getScheduledHistory

Get scheduled messages

```tl
messages.getScheduledHistory#f516760b peer:InputPeer hash:long = messages.Messages;
```

* ID : `#f516760b`
* Schema : API , Layer 233
* Added : [Layer 105](../../layer/105/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getScheduledHistory/](https://tl.liveproto.dev/method/messages.getScheduledHistory/)
* Telegram docs : [core.telegram.org/method/messages.getScheduledHistory](https://core.telegram.org/method/messages.getScheduledHistory)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer |
| `hash` | `long` | Required | Hash used for caching, for more info click here. To generate the hash, populate the ids array with the id, edit\_date (0 if unedited) and date (in this order) of the previously returned messages (in order, i.e. ids = \[id1, (edit\_date1 ?? 0), date1, id2, (edit\_date2 ?? 0), date2, ...\]) |

## Result

[`messages.Messages`](../../type/messages.Messages/README.md)

Constructors that can be returned : [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.messagesNotModified`](../../constructor/messages.messagesNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getHistory`](../../method/messages.getHistory/README.md) , [`messages.getSavedHistory`](../../method/messages.getSavedHistory/README.md) , [`messages.getScheduledMessages`](../../method/messages.getScheduledMessages/README.md) , [`messages.getDefaultHistoryTTL`](../../method/messages.getDefaultHistoryTTL/README.md) , [`messages.getPersonalChannelHistory`](../../method/messages.getPersonalChannelHistory/README.md) , [`messages.deleteHistory`](../../method/messages.deleteHistory/README.md) , [`messages.readHistory`](../../method/messages.readHistory/README.md) , [`messages.checkHistoryImport`](../../method/messages.checkHistoryImport/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 105](../../layer/105/README.md) : Added
