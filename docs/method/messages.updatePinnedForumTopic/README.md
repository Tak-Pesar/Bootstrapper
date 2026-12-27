[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / updatePinnedForumTopic

# messages.updatePinnedForumTopic

Pin or unpin forum topics

```tl
messages.updatePinnedForumTopic#175df251 peer:InputPeer topic_id:int pinned:Bool = Updates;
```

* ID : `#175df251`
* Schema : API , Layer 233
* Added : [Layer 216](../../layer/216/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.updatePinnedForumTopic/](https://tl.liveproto.dev/method/messages.updatePinnedForumTopic/)
* Telegram docs : [core.telegram.org/method/messages.updatePinnedForumTopic](https://core.telegram.org/method/messages.updatePinnedForumTopic)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The supergroup forum, private chat (for forum-enabled bots) or bot forum (for users) where the topic is located |
| `topic_id` | `int` | Required | Forum topic ID |
| `pinned` | [`Bool`](../../type/Bool/README.md) | Required | Whether to pin or unpin the topic |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |

## Related

[`messages.reorderPinnedForumTopics`](../../method/messages.reorderPinnedForumTopics/README.md) , [`messages.createForumTopic`](../../method/messages.createForumTopic/README.md) , [`messages.editForumTopic`](../../method/messages.editForumTopic/README.md) , [`messages.getForumTopics`](../../method/messages.getForumTopics/README.md) , [`messages.getForumTopicsByID`](../../method/messages.getForumTopicsByID/README.md) , [`messages.updatePinnedMessage`](../../method/messages.updatePinnedMessage/README.md) , [`messages.deleteTopicHistory`](../../method/messages.deleteTopicHistory/README.md) , [`messages.getPinnedDialogs`](../../method/messages.getPinnedDialogs/README.md)

## Layer history

* [Layer 216](../../layer/216/README.md) : Added
