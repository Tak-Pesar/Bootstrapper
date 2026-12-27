[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getPersonalChannelHistory

# messages.getPersonalChannelHistory

Fetch the message history of a user's personal channel

```tl
messages.getPersonalChannelHistory#55fb0996 user_id:InputUser limit:int max_id:int min_id:int hash:long = messages.Messages;
```

* ID : `#55fb0996`
* Schema : API , Layer 233
* Added : [Layer 225](../../layer/225/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getPersonalChannelHistory/](https://tl.liveproto.dev/method/messages.getPersonalChannelHistory/)
* Telegram docs : [core.telegram.org/method/messages.getPersonalChannelHistory](https://core.telegram.org/method/messages.getPersonalChannelHistory)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | The user whose personal channel history to fetch |
| `limit` | `int` | Required | Maximum number of results to return, see pagination |
| `max_id` | `int` | Required | If a positive value was transferred, the method will return only messages with IDs less than max\_id |
| `min_id` | `int` | Required | If a positive value was transferred, the method will return only messages with IDs more than min\_id |
| `hash` | `long` | Required | Result hash |

## Result

[`messages.Messages`](../../type/messages.Messages/README.md)

Constructors that can be returned : [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.messagesNotModified`](../../constructor/messages.messagesNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |

## Related

[`messages.getHistory`](../../method/messages.getHistory/README.md) , [`messages.getSavedHistory`](../../method/messages.getSavedHistory/README.md) , [`messages.getScheduledHistory`](../../method/messages.getScheduledHistory/README.md) , [`messages.getDefaultHistoryTTL`](../../method/messages.getDefaultHistoryTTL/README.md) , [`messages.deleteHistory`](../../method/messages.deleteHistory/README.md) , [`messages.readHistory`](../../method/messages.readHistory/README.md) , [`messages.checkHistoryImport`](../../method/messages.checkHistoryImport/README.md) , [`messages.deleteSavedHistory`](../../method/messages.deleteSavedHistory/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
