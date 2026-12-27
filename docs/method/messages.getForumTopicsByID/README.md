[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getForumTopicsByID

# messages.getForumTopicsByID

Get forum topics by their ID

```tl
messages.getForumTopicsByID#af0a4a08 peer:InputPeer topics:Vector<int> = messages.ForumTopics;
```

* ID : `#af0a4a08`
* Schema : API , Layer 233
* Added : [Layer 216](../../layer/216/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getForumTopicsByID/](https://tl.liveproto.dev/method/messages.getForumTopicsByID/)
* Telegram docs : [core.telegram.org/method/messages.getForumTopicsByID](https://core.telegram.org/method/messages.getForumTopicsByID)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The supergroup forum, private chat (for forum-enabled bots) or bot forum (for users) where the topic is located |
| `topics` | `Vector<int>` | Required | Topic IDs |

## Result

[`messages.ForumTopics`](../../type/messages.ForumTopics/README.md)

Constructors that can be returned : [`messages.forumTopics`](../../constructor/messages.forumTopics/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `TOPICS_EMPTY` | You specified no topic IDs |

## Related

[`messages.getForumTopics`](../../method/messages.getForumTopics/README.md) , [`messages.createForumTopic`](../../method/messages.createForumTopic/README.md) , [`messages.editForumTopic`](../../method/messages.editForumTopic/README.md) , [`messages.reorderPinnedForumTopics`](../../method/messages.reorderPinnedForumTopics/README.md) , [`messages.updatePinnedForumTopic`](../../method/messages.updatePinnedForumTopic/README.md) , [`messages.getSavedDialogsByID`](../../method/messages.getSavedDialogsByID/README.md) , [`messages.deleteTopicHistory`](../../method/messages.deleteTopicHistory/README.md)

## Layer history

* [Layer 216](../../layer/216/README.md) : Added
