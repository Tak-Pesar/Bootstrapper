[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / votesList

# messages.votesList

How users voted in a poll

```tl
messages.votesList#4899484e flags:# count:int votes:Vector<MessagePeerVote> chats:Vector<Chat> users:Vector<User> next_offset:flags.0?string = messages.VotesList;
```

* ID : `#4899484e`
* Schema : API , Layer 233
* Added : [Layer 109](../../layer/109/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.votesList/](https://tl.liveproto.dev/constructor/messages.votesList/)
* Telegram docs : [core.telegram.org/constructor/messages.votesList](https://core.telegram.org/constructor/messages.votesList)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `count` | `int` | Required | Total number of votes for all options (or only for the chosen option, if provided to [messages.getPollVotes](../../method/messages.getPollVotes/README.md)) |
| `votes` | `Vector<`[`MessagePeerVote`](../../type/MessagePeerVote/README.md)`>` | Required | Vote info for each user |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Mentioned chats |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Info about users that voted in the poll |
| `next_offset` | `string` | Optional `flags.0` | Offset to use with the next [messages.getPollVotes](../../method/messages.getPollVotes/README.md) request, empty string if no more results are available |

## Type

[`messages.VotesList`](../../type/messages.VotesList/README.md)

## Related

[`messages.messageReactionsList`](../../constructor/messages.messageReactionsList/README.md)

## Layer history

* [Layer 159](../../layer/159/README.md) : Changed
* [Layer 109](../../layer/109/README.md) : Added
