[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / reportMessagesDelivery

# messages.reportMessagesDelivery

Used for Telegram Gateway verification messages : indicate to the server that one or more messages were received by the client, if requested by the message.report\_delivery\_until\_date flag or the equivalent flag in push notifications

```tl
messages.reportMessagesDelivery#5a6d7395 flags:# push:flags.0?true peer:InputPeer id:Vector<int> = Bool;
```

* ID : `#5a6d7395`
* Schema : API , Layer 233
* Added : [Layer 196](../../layer/196/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.reportMessagesDelivery/](https://tl.liveproto.dev/method/messages.reportMessagesDelivery/)
* Telegram docs : [core.telegram.org/method/messages.reportMessagesDelivery](https://core.telegram.org/method/messages.reportMessagesDelivery)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `push` | `true` | Flag `flags.0` | Must be set if the messages were received from a push notification |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer where the messages were received |
| `id` | `Vector<int>` | Required | The IDs of the received messages |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.reportSponsoredMessage`](../../method/messages.reportSponsoredMessage/README.md) , [`messages.deleteMessages`](../../method/messages.deleteMessages/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.receivedMessages`](../../method/messages.receivedMessages/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md) , [`messages.clickSponsoredMessage`](../../method/messages.clickSponsoredMessage/README.md)

## Layer history

* [Layer 196](../../layer/196/README.md) : Added
