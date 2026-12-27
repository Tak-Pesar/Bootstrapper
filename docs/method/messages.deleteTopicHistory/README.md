[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / deleteTopicHistory

# messages.deleteTopicHistory

Delete message history of a forum topic

```tl
messages.deleteTopicHistory#d2816f10 peer:InputPeer top_msg_id:int = messages.AffectedHistory;
```

* ID : `#d2816f10`
* Schema : API , Layer 233
* Added : [Layer 216](../../layer/216/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.deleteTopicHistory/](https://tl.liveproto.dev/method/messages.deleteTopicHistory/)
* Telegram docs : [core.telegram.org/method/messages.deleteTopicHistory](https://core.telegram.org/method/messages.deleteTopicHistory)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The supergroup forum, private chat (for forum-enabled bots) or bot forum (for users) where the topic is located |
| `top_msg_id` | `int` | Required | Topic ID |

## Result

[`messages.AffectedHistory`](../../type/messages.AffectedHistory/README.md)

Constructors that can be returned : [`messages.affectedHistory`](../../constructor/messages.affectedHistory/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |

## Related

[`messages.deleteHistory`](../../method/messages.deleteHistory/README.md) , [`messages.deleteSavedHistory`](../../method/messages.deleteSavedHistory/README.md) , [`messages.deletePhoneCallHistory`](../../method/messages.deletePhoneCallHistory/README.md) , [`messages.getHistory`](../../method/messages.getHistory/README.md) , [`messages.readHistory`](../../method/messages.readHistory/README.md) , [`messages.checkHistoryImport`](../../method/messages.checkHistoryImport/README.md) , [`messages.createForumTopic`](../../method/messages.createForumTopic/README.md) , [`messages.editForumTopic`](../../method/messages.editForumTopic/README.md)

## Layer history

* [Layer 216](../../layer/216/README.md) : Added
