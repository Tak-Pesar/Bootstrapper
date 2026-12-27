[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / readMessageContents

# messages.readMessageContents

Notifies the sender about the recipient having listened a voice message or watched a video, emitting an [updateReadMessagesContents](../../constructor/updateReadMessagesContents/README.md)

```tl
messages.readMessageContents#36a73f77 id:Vector<int> = messages.AffectedMessages;
```

* ID : `#36a73f77`
* Schema : API , Layer 233
* Added : [Layer 17](../../layer/17/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.readMessageContents/](https://tl.liveproto.dev/method/messages.readMessageContents/)
* Telegram docs : [core.telegram.org/method/messages.readMessageContents](https://core.telegram.org/method/messages.readMessageContents)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `Vector<int>` | Required | Message ID list |

## Result

[`messages.AffectedMessages`](../../type/messages.AffectedMessages/README.md)

Constructors that can be returned : [`messages.affectedMessages`](../../constructor/messages.affectedMessages/README.md)

## Related

[`messages.getMessageReadParticipants`](../../method/messages.getMessageReadParticipants/README.md) , [`messages.deleteMessages`](../../method/messages.deleteMessages/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.receivedMessages`](../../method/messages.receivedMessages/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md) , [`messages.clickSponsoredMessage`](../../method/messages.clickSponsoredMessage/README.md)

## Layer history

* [Layer 24](../../layer/24/README.md) : Changed
* [Layer 17](../../layer/17/README.md) : Added
