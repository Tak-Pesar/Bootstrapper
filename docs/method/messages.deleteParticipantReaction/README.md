[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / deleteParticipantReaction

# messages.deleteParticipantReaction

As an admin, remove all of a specific participant's reactions from a single message

```tl
messages.deleteParticipantReaction#e3b7f82c peer:InputPeer msg_id:int participant:InputPeer = Updates;
```

* ID : `#e3b7f82c`
* Schema : API , Layer 233
* Added : [Layer 225](../../layer/225/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.deleteParticipantReaction/](https://tl.liveproto.dev/method/messages.deleteParticipantReaction/)
* Telegram docs : [core.telegram.org/method/messages.deleteParticipantReaction](https://core.telegram.org/method/messages.deleteParticipantReaction)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The group or channel where the message is located |
| `msg_id` | `int` | Required | ID of the message whose reactions should be removed |
| `participant` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The participant whose reactions should be removed from the message |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.deleteParticipantReactions`](../../method/messages.deleteParticipantReactions/README.md) , [`messages.readReactions`](../../method/messages.readReactions/README.md) , [`messages.reportReaction`](../../method/messages.reportReaction/README.md) , [`messages.sendReaction`](../../method/messages.sendReaction/README.md) , [`messages.clearRecentReactions`](../../method/messages.clearRecentReactions/README.md) , [`messages.getAvailableReactions`](../../method/messages.getAvailableReactions/README.md) , [`messages.getMessagesReactions`](../../method/messages.getMessagesReactions/README.md) , [`messages.getRecentReactions`](../../method/messages.getRecentReactions/README.md)

## Layer history

* [Layer 225](../../layer/225/README.md) : Added
