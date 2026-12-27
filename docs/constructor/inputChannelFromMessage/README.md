[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputChannelFromMessage

# inputChannelFromMessage

Defines a min channel that was seen in a certain message of a certain chat

```tl
inputChannelFromMessage#5b934f9d peer:InputPeer msg_id:int channel_id:long = InputChannel;
```

* ID : `#5b934f9d`
* Schema : API , Layer 233
* Added : [Layer 100](../../layer/100/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputChannelFromMessage/](https://tl.liveproto.dev/constructor/inputChannelFromMessage/)
* Telegram docs : [core.telegram.org/constructor/inputChannelFromMessage](https://core.telegram.org/constructor/inputChannelFromMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The chat where the channel was seen |
| `msg_id` | `int` | Required | The message ID in the chat where the channel was seen |
| `channel_id` | `long` | Required | The channel ID |

## Type

[`InputChannel`](../../type/InputChannel/README.md)

Other constructors of this type : [`inputChannelEmpty`](../../constructor/inputChannelEmpty/README.md) , [`inputChannel`](../../constructor/inputChannel/README.md)

## Related

[`inputPeerChannelFromMessage`](../../constructor/inputPeerChannelFromMessage/README.md) , [`inputUserFromMessage`](../../constructor/inputUserFromMessage/README.md) , [`inputPeerUserFromMessage`](../../constructor/inputPeerUserFromMessage/README.md) , [`messageActionChannelMigrateFrom`](../../constructor/messageActionChannelMigrateFrom/README.md) , [`inputChannel`](../../constructor/inputChannel/README.md) , [`channelMessagesFilter`](../../constructor/channelMessagesFilter/README.md) , [`inputChannelEmpty`](../../constructor/inputChannelEmpty/README.md) , [`inputInvoiceMessage`](../../constructor/inputInvoiceMessage/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 100](../../layer/100/README.md) : Added
