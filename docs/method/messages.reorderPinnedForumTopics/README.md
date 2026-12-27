[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / reorderPinnedForumTopics

# messages.reorderPinnedForumTopics

Reorder pinned forum topics

```tl
messages.reorderPinnedForumTopics#e7841f0 flags:# force:flags.0?true peer:InputPeer order:Vector<int> = Updates;
```

* ID : `#0e7841f0`
* Schema : API , Layer 233
* Added : [Layer 216](../../layer/216/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.reorderPinnedForumTopics/](https://tl.liveproto.dev/method/messages.reorderPinnedForumTopics/)
* Telegram docs : [core.telegram.org/method/messages.reorderPinnedForumTopics](https://core.telegram.org/method/messages.reorderPinnedForumTopics)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `force` | `true` | Flag `flags.0` | If not set, the order of only the topics present both server-side and in order will be changed (i.e. mentioning topics not pinned server-side in order will not pin them, and not mentioning topics pinned server-side will not unpin them). If set, the entire server-side pinned topic list will be replaced with order (i.e. mentioning topics not pinned server-side in order will pin them, and not mentioning topics pinned server-side will unpin them) |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The supergroup forum, private chat (for forum-enabled bots) or bot forum (for users) where the topic is located |
| `order` | `Vector<int>` | Required | Topic IDs |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |

## Related

[`messages.updatePinnedForumTopic`](../../method/messages.updatePinnedForumTopic/README.md) , [`messages.createForumTopic`](../../method/messages.createForumTopic/README.md) , [`messages.editForumTopic`](../../method/messages.editForumTopic/README.md) , [`messages.getForumTopics`](../../method/messages.getForumTopics/README.md) , [`messages.getForumTopicsByID`](../../method/messages.getForumTopicsByID/README.md) , [`messages.reorderPinnedDialogs`](../../method/messages.reorderPinnedDialogs/README.md) , [`messages.reorderPinnedSavedDialogs`](../../method/messages.reorderPinnedSavedDialogs/README.md) , [`messages.deleteTopicHistory`](../../method/messages.deleteTopicHistory/README.md)

## Layer history

* [Layer 216](../../layer/216/README.md) : Added
