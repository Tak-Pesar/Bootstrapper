[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getPollResults

# messages.getPollResults

Get poll results

```tl
messages.getPollResults#eda3e33b peer:InputPeer msg_id:int poll_hash:long = Updates;
```

* ID : `#eda3e33b`
* Schema : API , Layer 233
* Added : [Layer 91](../../layer/91/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getPollResults/](https://tl.liveproto.dev/method/messages.getPollResults/)
* Telegram docs : [core.telegram.org/method/messages.getPollResults](https://core.telegram.org/method/messages.getPollResults)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where the poll was found |
| `msg_id` | `int` | Required | Message ID of poll message |
| `poll_hash` | `long` | Required | Pass the poll.hash from the last received poll state; the server skips returning unchanged data |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getPollVotes`](../../method/messages.getPollVotes/README.md) , [`messages.getInlineBotResults`](../../method/messages.getInlineBotResults/README.md) , [`messages.getSearchResultsCalendar`](../../method/messages.getSearchResultsCalendar/README.md) , [`messages.getSearchResultsPositions`](../../method/messages.getSearchResultsPositions/README.md) , [`messages.getUnreadPollVotes`](../../method/messages.getUnreadPollVotes/README.md) , [`messages.addPollAnswer`](../../method/messages.addPollAnswer/README.md) , [`messages.deletePollAnswer`](../../method/messages.deletePollAnswer/README.md) , [`messages.readPollVotes`](../../method/messages.readPollVotes/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Changed
* [Layer 91](../../layer/91/README.md) : Added
