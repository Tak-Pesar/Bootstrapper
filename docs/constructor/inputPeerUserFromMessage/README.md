[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputPeerUserFromMessage

# inputPeerUserFromMessage

Defines a min user that was seen in a certain message of a certain chat

```tl
inputPeerUserFromMessage#a87b0a1c peer:InputPeer msg_id:int user_id:long = InputPeer;
```

* ID : `#a87b0a1c`
* Schema : API , Layer 233
* Added : [Layer 100](../../layer/100/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputPeerUserFromMessage/](https://tl.liveproto.dev/constructor/inputPeerUserFromMessage/)
* Telegram docs : [core.telegram.org/constructor/inputPeerUserFromMessage](https://core.telegram.org/constructor/inputPeerUserFromMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The chat where the user was seen |
| `msg_id` | `int` | Required | The message ID |
| `user_id` | `long` | Required | The identifier of the user that was seen |

## Type

[`InputPeer`](../../type/InputPeer/README.md)

Other constructors of this type : [`inputPeerEmpty`](../../constructor/inputPeerEmpty/README.md) , [`inputPeerSelf`](../../constructor/inputPeerSelf/README.md) , [`inputPeerChat`](../../constructor/inputPeerChat/README.md) , [`inputPeerUser`](../../constructor/inputPeerUser/README.md) , [`inputPeerChannel`](../../constructor/inputPeerChannel/README.md) , [`inputPeerChannelFromMessage`](../../constructor/inputPeerChannelFromMessage/README.md)

## Related

[`inputUserFromMessage`](../../constructor/inputUserFromMessage/README.md) , [`inputPeerChannelFromMessage`](../../constructor/inputPeerChannelFromMessage/README.md) , [`inputPeerUser`](../../constructor/inputPeerUser/README.md) , [`messagePeerVoteInputOption`](../../constructor/messagePeerVoteInputOption/README.md) , [`inputChannelFromMessage`](../../constructor/inputChannelFromMessage/README.md) , [`inputUser`](../../constructor/inputUser/README.md) , [`peerUser`](../../constructor/peerUser/README.md) , [`inputDialogPeer`](../../constructor/inputDialogPeer/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 100](../../layer/100/README.md) : Added
