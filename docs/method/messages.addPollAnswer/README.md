[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / addPollAnswer

# messages.addPollAnswer

Add an answer option to an open-answer poll

```tl
messages.addPollAnswer#19bc4b6d peer:InputPeer msg_id:int answer:PollAnswer = Updates;
```

* ID : `#19bc4b6d`
* Schema : API , Layer 233
* Added : [Layer 224](../../layer/224/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.addPollAnswer/](https://tl.liveproto.dev/method/messages.addPollAnswer/)
* Telegram docs : [core.telegram.org/method/messages.addPollAnswer](https://core.telegram.org/method/messages.addPollAnswer)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where the poll is located |
| `msg_id` | `int` | Required | Message ID of the poll |
| `answer` | [`PollAnswer`](../../type/PollAnswer/README.md) | Required | The new answer option to add, use [inputPollAnswer](../../constructor/inputPollAnswer/README.md) |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.deletePollAnswer`](../../method/messages.deletePollAnswer/README.md) , [`messages.getPollResults`](../../method/messages.getPollResults/README.md) , [`messages.getPollVotes`](../../method/messages.getPollVotes/README.md) , [`messages.readPollVotes`](../../method/messages.readPollVotes/README.md) , [`messages.getBotCallbackAnswer`](../../method/messages.getBotCallbackAnswer/README.md) , [`messages.getUnreadPollVotes`](../../method/messages.getUnreadPollVotes/README.md) , [`messages.setBotCallbackAnswer`](../../method/messages.setBotCallbackAnswer/README.md) , [`messages.getBotWidgetQueryAnswer`](../../method/messages.getBotWidgetQueryAnswer/README.md)

## Layer history

* [Layer 224](../../layer/224/README.md) : Added
