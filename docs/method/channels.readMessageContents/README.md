[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / readMessageContents

# channels.readMessageContents

Mark channel/supergroup message contents as read, emitting an [updateChannelReadMessagesContents](../../constructor/updateChannelReadMessagesContents/README.md)

```tl
channels.readMessageContents#eab5dc38 channel:InputChannel id:Vector<int> = Bool;
```

* ID : `#eab5dc38`
* Schema : API , Layer 233
* Added : [Layer 71](../../layer/71/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.readMessageContents/](https://tl.liveproto.dev/method/channels.readMessageContents/)
* Telegram docs : [core.telegram.org/method/channels.readMessageContents](https://core.telegram.org/method/channels.readMessageContents)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Channel/supergroup |
| `id` | `Vector<int>` | Required | IDs of messages whose contents should be marked as read |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 406 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |

## Related

[`channels.deleteMessages`](../../method/channels.deleteMessages/README.md) , [`channels.getMessages`](../../method/channels.getMessages/README.md) , [`channels.exportMessageLink`](../../method/channels.exportMessageLink/README.md) , [`channels.getMessageAuthor`](../../method/channels.getMessageAuthor/README.md) , [`channels.restrictSponsoredMessages`](../../method/channels.restrictSponsoredMessages/README.md) , [`channels.updatePaidMessagesPrice`](../../method/channels.updatePaidMessagesPrice/README.md) , [`channels.toggleViewForumAsMessages`](../../method/channels.toggleViewForumAsMessages/README.md)

## Layer history

* [Layer 71](../../layer/71/README.md) : Added
