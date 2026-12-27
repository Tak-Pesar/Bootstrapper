[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / receivedMessages

# messages.receivedMessages

Confirms receipt of messages by a client, cancels PUSH-notification sending

```tl
messages.receivedMessages#5a954c0 max_id:int = Vector<ReceivedNotifyMessage>;
```

* ID : `#05a954c0`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.receivedMessages/](https://tl.liveproto.dev/method/messages.receivedMessages/)
* Telegram docs : [core.telegram.org/method/messages.receivedMessages](https://core.telegram.org/method/messages.receivedMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `max_id` | `int` | Required | Maximum message ID available in a client |

## Result

`Vector<`[`ReceivedNotifyMessage`](../../type/ReceivedNotifyMessage/README.md)`>`

Constructors that can be returned : [`receivedNotifyMessage`](../../constructor/receivedNotifyMessage/README.md)

## Related

[`messages.deleteMessages`](../../method/messages.deleteMessages/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.receivedQueue`](../../method/messages.receivedQueue/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md) , [`messages.clickSponsoredMessage`](../../method/messages.clickSponsoredMessage/README.md) , [`messages.deleteScheduledMessages`](../../method/messages.deleteScheduledMessages/README.md)

## Layer history

* [Layer 28](../../layer/28/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
