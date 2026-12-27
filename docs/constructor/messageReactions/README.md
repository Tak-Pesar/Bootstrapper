[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageReactions

# messageReactions

Message reactions

```tl
messageReactions#a339f0b flags:# min:flags.0?true can_see_list:flags.2?true reactions_as_tags:flags.3?true results:Vector<ReactionCount> recent_reactions:flags.1?Vector<MessagePeerReaction> top_reactors:flags.4?Vector<MessageReactor> = MessageReactions;
```

* ID : `#0a339f0b`
* Schema : API , Layer 233
* Added : [Layer 136](../../layer/136/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageReactions/](https://tl.liveproto.dev/constructor/messageReactions/)
* Telegram docs : [core.telegram.org/constructor/messageReactions](https://core.telegram.org/constructor/messageReactions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `min` | `true` | Flag `flags.0` | Similar to min objects, used for message reaction constructors that are the same for all users so they don't have the reactions sent by the current user (you can use [messages.getMessagesReactions](../../method/messages.getMessagesReactions/README.md) to get the full reaction info) |
| `can_see_list` | `true` | Flag `flags.2` | Whether [messages.getMessageReactionsList](../../method/messages.getMessageReactionsList/README.md) can be used to see how each specific peer reacted to the message |
| `reactions_as_tags` | `true` | Flag `flags.3` | If set or if there are no reactions, all present and future reactions should be treated as message tags, see here for more info |
| `results` | `Vector<`[`ReactionCount`](../../type/ReactionCount/README.md)`>` | Required | Reactions |
| `recent_reactions` | `Vector<`[`MessagePeerReaction`](../../type/MessagePeerReaction/README.md)`>` | Optional `flags.1` | List of recent peers and their reactions |
| `top_reactors` | `Vector<`[`MessageReactor`](../../type/MessageReactor/README.md)`>` | Optional `flags.4` | Paid Telegram Star reactions leaderboard for this message |

## Type

[`MessageReactions`](../../type/MessageReactions/README.md)

## Related

[`messagePeerReaction`](../../constructor/messagePeerReaction/README.md) , [`updateMessageReactions`](../../constructor/updateMessageReactions/README.md) , [`updateBotMessageReaction`](../../constructor/updateBotMessageReaction/README.md) , [`updateBotMessageReactions`](../../constructor/updateBotMessageReactions/README.md) , [`message`](../../constructor/message/README.md) , [`availableReaction`](../../constructor/availableReaction/README.md) , [`draftMessage`](../../constructor/draftMessage/README.md) , [`encryptedMessage`](../../constructor/encryptedMessage/README.md)

## Layer history

* [Layer 186](../../layer/186/README.md) : Changed
* [Layer 171](../../layer/171/README.md) : Changed
* [Layer 138](../../layer/138/README.md) : Changed
* [Layer 136](../../layer/136/README.md) : Added
