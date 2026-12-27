[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputPeerChannelFromMessage

# inputPeerChannelFromMessage

Defines a min channel that was seen in a certain message of a certain chat

```tl
inputPeerChannelFromMessage#bd2a0840 peer:InputPeer msg_id:int channel_id:long = InputPeer;
```

* ID : `#bd2a0840`
* Schema : API , Layer 233
* Added : [Layer 100](../../layer/100/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputPeerChannelFromMessage/](https://tl.liveproto.dev/constructor/inputPeerChannelFromMessage/)
* Telegram docs : [core.telegram.org/constructor/inputPeerChannelFromMessage](https://core.telegram.org/constructor/inputPeerChannelFromMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The chat where the channel's message was seen |
| `msg_id` | `int` | Required | The message ID |
| `channel_id` | `long` | Required | The identifier of the channel that was seen |

## Type

[`InputPeer`](../../type/InputPeer/README.md)

Other constructors of this type : [`inputPeerEmpty`](../../constructor/inputPeerEmpty/README.md) , [`inputPeerSelf`](../../constructor/inputPeerSelf/README.md) , [`inputPeerChat`](../../constructor/inputPeerChat/README.md) , [`inputPeerUser`](../../constructor/inputPeerUser/README.md) , [`inputPeerChannel`](../../constructor/inputPeerChannel/README.md) , [`inputPeerUserFromMessage`](../../constructor/inputPeerUserFromMessage/README.md)

## Related

[`inputChannelFromMessage`](../../constructor/inputChannelFromMessage/README.md) , [`inputPeerUserFromMessage`](../../constructor/inputPeerUserFromMessage/README.md) , [`inputPeerChannel`](../../constructor/inputPeerChannel/README.md) , [`messagePeerVoteInputOption`](../../constructor/messagePeerVoteInputOption/README.md) , [`inputUserFromMessage`](../../constructor/inputUserFromMessage/README.md) , [`messageActionChannelMigrateFrom`](../../constructor/messageActionChannelMigrateFrom/README.md) , [`inputChannel`](../../constructor/inputChannel/README.md) , [`peerChannel`](../../constructor/peerChannel/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 100](../../layer/100/README.md) : Added
