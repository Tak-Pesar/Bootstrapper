[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / deleteMessages

# channels.deleteMessages

Delete messages in a channel/supergroup

```tl
channels.deleteMessages#84c1fd4e channel:InputChannel id:Vector<int> = messages.AffectedMessages;
```

* ID : `#84c1fd4e`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.deleteMessages/](https://tl.liveproto.dev/method/channels.deleteMessages/)
* Telegram docs : [core.telegram.org/method/channels.deleteMessages](https://core.telegram.org/method/channels.deleteMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Channel/supergroup |
| `id` | `Vector<int>` | Required | IDs of messages to delete |

## Result

[`messages.AffectedMessages`](../../type/messages.AffectedMessages/README.md)

Constructors that can be returned : [`messages.affectedMessages`](../../constructor/messages.affectedMessages/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 406 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 420 | `FROZEN_METHOD_INVALID` | The current account is frozen, and thus cannot execute the specified action |
| 403 | `MESSAGE_DELETE_FORBIDDEN` | You can't delete one of the messages you tried to delete, most likely because it is a service message |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |

## Related

[`channels.getMessages`](../../method/channels.getMessages/README.md) , [`channels.exportMessageLink`](../../method/channels.exportMessageLink/README.md) , [`channels.getMessageAuthor`](../../method/channels.getMessageAuthor/README.md) , [`channels.readMessageContents`](../../method/channels.readMessageContents/README.md) , [`channels.restrictSponsoredMessages`](../../method/channels.restrictSponsoredMessages/README.md) , [`channels.updatePaidMessagesPrice`](../../method/channels.updatePaidMessagesPrice/README.md) , [`channels.toggleViewForumAsMessages`](../../method/channels.toggleViewForumAsMessages/README.md)

## Layer history

* [Layer 38](../../layer/38/README.md) : Added
