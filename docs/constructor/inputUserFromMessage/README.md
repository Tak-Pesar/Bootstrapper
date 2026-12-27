[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputUserFromMessage

# inputUserFromMessage

Defines a min user that was seen in a certain message of a certain chat

```tl
inputUserFromMessage#1da448e2 peer:InputPeer msg_id:int user_id:long = InputUser;
```

* ID : `#1da448e2`
* Schema : API , Layer 233
* Added : [Layer 100](../../layer/100/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputUserFromMessage/](https://tl.liveproto.dev/constructor/inputUserFromMessage/)
* Telegram docs : [core.telegram.org/constructor/inputUserFromMessage](https://core.telegram.org/constructor/inputUserFromMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The chat where the user was seen |
| `msg_id` | `int` | Required | The message ID |
| `user_id` | `long` | Required | The identifier of the user that was seen |

## Type

[`InputUser`](../../type/InputUser/README.md)

Other constructors of this type : [`inputUserEmpty`](../../constructor/inputUserEmpty/README.md) , [`inputUserSelf`](../../constructor/inputUserSelf/README.md) , [`inputUser`](../../constructor/inputUser/README.md)

## Related

[`inputPeerUserFromMessage`](../../constructor/inputPeerUserFromMessage/README.md) , [`inputChannelFromMessage`](../../constructor/inputChannelFromMessage/README.md) , [`inputPeerChannelFromMessage`](../../constructor/inputPeerChannelFromMessage/README.md) , [`inputUser`](../../constructor/inputUser/README.md) , [`inputInvoiceMessage`](../../constructor/inputInvoiceMessage/README.md) , [`inputMessageID`](../../constructor/inputMessageID/README.md) , [`inputMessagePinned`](../../constructor/inputMessagePinned/README.md) , [`inputNotifyUsers`](../../constructor/inputNotifyUsers/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 100](../../layer/100/README.md) : Added
