[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / VotesList

# messages.VotesList

How users voted in a poll

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.VotesList/](https://tl.liveproto.dev/type/messages.VotesList/)
* Telegram docs : [core.telegram.org/type/messages.VotesList](https://core.telegram.org/type/messages.VotesList)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.votesList`](../../constructor/messages.votesList/README.md) | `#4899484e` | How users voted in a poll |

## Signature

```tl
messages.votesList#4899484e flags:# count:int votes:Vector<MessagePeerVote> chats:Vector<Chat> users:Vector<User> next_offset:flags.0?string = messages.VotesList;
```

## Used by

### Returned by 1

[`messages.getPollVotes`](../../method/messages.getPollVotes/README.md)

## Layer history

* [Layer 109](../../layer/109/README.md) : Added
