[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / readHistory

# messages.readHistory

Marks message history as read

```tl
messages.readHistory#e306d3a peer:InputPeer max_id:int = messages.AffectedMessages;
```

* ID : `#0e306d3a`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.readHistory/](https://tl.liveproto.dev/method/messages.readHistory/)
* Telegram docs : [core.telegram.org/method/messages.readHistory](https://core.telegram.org/method/messages.readHistory)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Target user or group |
| `max_id` | `int` | Required | If a positive value is passed, only messages with identifiers less than or equal to the given one will be read |

## Result

[`messages.AffectedMessages`](../../type/messages.AffectedMessages/README.md)

Constructors that can be returned : [`messages.affectedMessages`](../../constructor/messages.affectedMessages/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BUSINESS_CONNECTION_INVALID` | The connection\_id passed to the wrapping [invokeWithBusinessConnection](../../method/invokeWithBusinessConnection/README.md) call is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.readEncryptedHistory`](../../method/messages.readEncryptedHistory/README.md) , [`messages.readSavedHistory`](../../method/messages.readSavedHistory/README.md) , [`messages.deleteHistory`](../../method/messages.deleteHistory/README.md) , [`messages.getHistory`](../../method/messages.getHistory/README.md) , [`messages.checkHistoryImport`](../../method/messages.checkHistoryImport/README.md) , [`messages.deleteSavedHistory`](../../method/messages.deleteSavedHistory/README.md) , [`messages.deleteTopicHistory`](../../method/messages.deleteTopicHistory/README.md) , [`messages.getSavedHistory`](../../method/messages.getSavedHistory/README.md)

## Layer history

* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 25](../../layer/25/README.md) : Changed
* [Layer 18](../../layer/18/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
