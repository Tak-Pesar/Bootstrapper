[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getPollVotes

# messages.getPollVotes

Get poll results for non-anonymous polls

```tl
messages.getPollVotes#b86e380e flags:# peer:InputPeer id:int option:flags.0?bytes offset:flags.1?string limit:int = messages.VotesList;
```

* ID : `#b86e380e`
* Schema : API , Layer 233
* Added : [Layer 109](../../layer/109/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getPollVotes/](https://tl.liveproto.dev/method/messages.getPollVotes/)
* Telegram docs : [core.telegram.org/method/messages.getPollVotes](https://core.telegram.org/method/messages.getPollVotes)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Chat where the poll was sent |
| `id` | `int` | Required | Message ID |
| `option` | `bytes` | Optional `flags.0` | Get only results for the specified poll option |
| `offset` | `string` | Optional `flags.1` | Offset for results, taken from the next\_offset field of [messages.votesList](../../constructor/messages.votesList/README.md), initially an empty string. Note: if no more results are available, the method call will return an empty next\_offset; thus, avoid providing the next\_offset returned in [messages.votesList](../../constructor/messages.votesList/README.md) if it is empty, to avoid an infinite loop |
| `limit` | `int` | Required | Number of results to return |

## Result

[`messages.VotesList`](../../type/messages.VotesList/README.md)

Constructors that can be returned : [`messages.votesList`](../../constructor/messages.votesList/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `BROADCAST_FORBIDDEN` | Channel poll voters and reactions cannot be fetched to prevent deanonymization |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 403 | `POLL_VOTE_REQUIRED` | Cast a vote in the poll before calling this method |

## Related

[`messages.getUnreadPollVotes`](../../method/messages.getUnreadPollVotes/README.md) , [`messages.readPollVotes`](../../method/messages.readPollVotes/README.md) , [`messages.getPollResults`](../../method/messages.getPollResults/README.md) , [`messages.sendVote`](../../method/messages.sendVote/README.md) , [`messages.addPollAnswer`](../../method/messages.addPollAnswer/README.md) , [`messages.deletePollAnswer`](../../method/messages.deletePollAnswer/README.md)

## Layer history

* [Layer 109](../../layer/109/README.md) : Added
