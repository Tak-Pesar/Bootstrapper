[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getSponsoredMessages

# messages.getSponsoredMessages

Get a list of sponsored messages for a peer, see here for more info

```tl
messages.getSponsoredMessages#3d6ce850 flags:# peer:InputPeer msg_id:flags.0?int = messages.SponsoredMessages;
```

* ID : `#3d6ce850`
* Schema : API , Layer 233
* Added : [Layer 192](../../layer/192/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getSponsoredMessages/](https://tl.liveproto.dev/method/messages.getSponsoredMessages/)
* Telegram docs : [core.telegram.org/method/messages.getSponsoredMessages](https://core.telegram.org/method/messages.getSponsoredMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The currently open channel/bot |
| `msg_id` | `int` | Optional `flags.0` | Must be set when fetching sponsored messages to show on channel videos |

## Result

[`messages.SponsoredMessages`](../../type/messages.SponsoredMessages/README.md)

Constructors that can be returned : [`messages.sponsoredMessages`](../../constructor/messages.sponsoredMessages/README.md) , [`messages.sponsoredMessagesEmpty`](../../constructor/messages.sponsoredMessagesEmpty/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |

## Related

[`messages.clickSponsoredMessage`](../../method/messages.clickSponsoredMessage/README.md) , [`messages.reportSponsoredMessage`](../../method/messages.reportSponsoredMessage/README.md) , [`messages.viewSponsoredMessage`](../../method/messages.viewSponsoredMessage/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.getDiscussionMessage`](../../method/messages.getDiscussionMessage/README.md) , [`messages.getMessagesReactions`](../../method/messages.getMessagesReactions/README.md) , [`messages.getMessagesViews`](../../method/messages.getMessagesViews/README.md) , [`messages.getRichMessage`](../../method/messages.getRichMessage/README.md)

## Layer history

* [Layer 205](../../layer/205/README.md) : Changed
* [Layer 192](../../layer/192/README.md) : Added
