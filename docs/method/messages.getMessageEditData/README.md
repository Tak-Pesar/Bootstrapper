[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getMessageEditData

# messages.getMessageEditData

Find out if a media message's caption can be edited

```tl
messages.getMessageEditData#fda68d36 peer:InputPeer id:int = messages.MessageEditData;
```

* ID : `#fda68d36`
* Schema : API , Layer 233
* Added : [Layer 51](../../layer/51/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getMessageEditData/](https://tl.liveproto.dev/method/messages.getMessageEditData/)
* Telegram docs : [core.telegram.org/method/messages.getMessageEditData](https://core.telegram.org/method/messages.getMessageEditData)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where the media was sent |
| `id` | `int` | Required | ID of message |

## Result

[`messages.MessageEditData`](../../type/messages.MessageEditData/README.md)

Constructors that can be returned : [`messages.messageEditData`](../../constructor/messages.messageEditData/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 403 | `MESSAGE_AUTHOR_REQUIRED` | Message author required |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.editMessageWidgetData`](../../method/messages.editMessageWidgetData/README.md) , [`messages.editInlineBotMessageWidgetData`](../../method/messages.editInlineBotMessageWidgetData/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.editWidgetData`](../../method/messages.editWidgetData/README.md) , [`messages.getDiscussionMessage`](../../method/messages.getDiscussionMessage/README.md) , [`messages.getMessagesReactions`](../../method/messages.getMessagesReactions/README.md) , [`messages.getMessagesViews`](../../method/messages.getMessagesViews/README.md)

## Layer history

* [Layer 51](../../layer/51/README.md) : Added
