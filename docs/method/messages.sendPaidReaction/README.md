[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / sendPaidReaction

# messages.sendPaidReaction

Sends one or more paid Telegram Star reactions , transferring Telegram Stars to a channel's balance

```tl
messages.sendPaidReaction#58bbcb50 flags:# peer:InputPeer msg_id:int count:int random_id:long private:flags.0?PaidReactionPrivacy = Updates;
```

* ID : `#58bbcb50`
* Schema : API , Layer 233
* Added : [Layer 186](../../layer/186/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.sendPaidReaction/](https://tl.liveproto.dev/method/messages.sendPaidReaction/)
* Telegram docs : [core.telegram.org/method/messages.sendPaidReaction](https://core.telegram.org/method/messages.sendPaidReaction)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The channel |
| `msg_id` | `int` | Required | The message to react to |
| `count` | `int` | Required | The number of stars to send (each will increment the reaction counter by one) |
| `random_id` | `long` | Required | Unique client message ID required to prevent message resending. Note: this argument must be composed of a 64-bit integer where the lower 32 bits are random, and the higher 32 bits are equal to the current unixtime, i.e. \`uint64\_t random\_id = (time() \<\< 32). See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `private` | [`PaidReactionPrivacy`](../../type/PaidReactionPrivacy/README.md) | Optional `flags.0` | Each post with star reactions has a leaderboard with the top senders, but users can opt out of appearing there if they prefer more privacy. Not populating this field will use the default reaction privacy, stored on the server and synced to clients using [updatePaidReactionPrivacy](../../constructor/updatePaidReactionPrivacy/README.md) (see here for more info) |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BALANCE_TOO_LOW` | The transaction cannot be completed because the current Telegram Stars balance is too low |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `RANDOM_ID_EMPTY` | Random ID empty |
| 400 | `RANDOM_ID_EXPIRED` | The specified random\_id was expired (most likely it didn't follow the required \`uint64\_t random\_id = (time() \<\< 32) |
| 400 | `REACTIONS_COUNT_INVALID` | The specified number of reactions is invalid |
| 400 | `SEND_AS_PEER_INVALID` | You can't send messages as the specified peer |

## Related

[`messages.getPaidReactionPrivacy`](../../method/messages.getPaidReactionPrivacy/README.md) , [`messages.togglePaidReactionPrivacy`](../../method/messages.togglePaidReactionPrivacy/README.md) , [`messages.sendReaction`](../../method/messages.sendReaction/README.md) , [`messages.readReactions`](../../method/messages.readReactions/README.md) , [`messages.reportReaction`](../../method/messages.reportReaction/README.md) , [`messages.clearRecentReactions`](../../method/messages.clearRecentReactions/README.md) , [`messages.deleteParticipantReaction`](../../method/messages.deleteParticipantReaction/README.md) , [`messages.deleteParticipantReactions`](../../method/messages.deleteParticipantReactions/README.md)

## Layer history

* [Layer 199](../../layer/199/README.md) : Changed
* [Layer 187](../../layer/187/README.md) : Changed
* [Layer 186](../../layer/186/README.md) : Added
