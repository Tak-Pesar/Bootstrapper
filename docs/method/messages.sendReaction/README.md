[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / sendReaction

# messages.sendReaction

React to message

```tl
messages.sendReaction#d30d78d4 flags:# big:flags.1?true add_to_recent:flags.2?true peer:InputPeer msg_id:int reaction:flags.0?Vector<Reaction> = Updates;
```

* ID : `#d30d78d4`
* Schema : API , Layer 233
* Added : [Layer 136](../../layer/136/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.sendReaction/](https://tl.liveproto.dev/method/messages.sendReaction/)
* Telegram docs : [core.telegram.org/method/messages.sendReaction](https://core.telegram.org/method/messages.sendReaction)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `big` | `true` | Flag `flags.1` | Whether a bigger and longer reaction should be shown |
| `add_to_recent` | `true` | Flag `flags.2` | Whether to add this reaction to the recent reactions list |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer |
| `msg_id` | `int` | Required | Message ID to react to |
| `reaction` | `Vector<`[`Reaction`](../../type/Reaction/README.md)`>` | Optional `flags.0` | A list of reactions (doesn't accept [reactionPaid](../../constructor/reactionPaid/README.md) constructors, use [messages.sendPaidReaction](../../method/messages.sendPaidReaction/README.md) to send paid reactions, instead) |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `CUSTOM_REACTIONS_TOO_MANY` | Too many custom reactions were specified |
| 400 | `DOCUMENT_INVALID` | The specified document is invalid |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `MESSAGE_NOT_MODIFIED` | The provided message data is identical to the previous message data, the message wasn't modified |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 403 | `PREMIUM_ACCOUNT_REQUIRED` | A premium account is required to execute this action |
| 400 | `REACTIONS_TOO_MANY` | The message already has exactly reactions\_uniq\_max reaction emojis, you can't react with a new emoji, see the docs for more info |
| 400 | `REACTION_EMPTY` | Empty reaction provided |
| 400 | `REACTION_INVALID` | The specified reaction is invalid |
| 403 | `USER_BANNED_IN_CHANNEL` | You're banned from sending messages in supergroups/channels |

## Related

[`messages.sendPaidReaction`](../../method/messages.sendPaidReaction/README.md) , [`messages.readReactions`](../../method/messages.readReactions/README.md) , [`messages.reportReaction`](../../method/messages.reportReaction/README.md) , [`messages.clearRecentReactions`](../../method/messages.clearRecentReactions/README.md) , [`messages.deleteParticipantReaction`](../../method/messages.deleteParticipantReaction/README.md) , [`messages.deleteParticipantReactions`](../../method/messages.deleteParticipantReactions/README.md) , [`messages.getAvailableReactions`](../../method/messages.getAvailableReactions/README.md) , [`messages.getMessagesReactions`](../../method/messages.getMessagesReactions/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Changed
* [Layer 138](../../layer/138/README.md) : Changed
* [Layer 136](../../layer/136/README.md) : Added
