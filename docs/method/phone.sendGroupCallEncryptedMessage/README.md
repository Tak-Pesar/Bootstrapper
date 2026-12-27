[Overview](../../README.md) / [Methods](../../methods.md) / [phone](../../methods.md#phone) / sendGroupCallEncryptedMessage

# phone.sendGroupCallEncryptedMessage

Send an E2E-encrypted message or emoji reaction to all participants of a conference call. This method can only be used with conferences; see here for the serialization and encryption process

```tl
phone.sendGroupCallEncryptedMessage#e5afa56d call:InputGroupCall encrypted_message:bytes = Bool;
```

* ID : `#e5afa56d`
* Schema : API , Layer 233
* Added : [Layer 216](../../layer/216/README.md)
* LiveProto TL : [tl.liveproto.dev/method/phone.sendGroupCallEncryptedMessage/](https://tl.liveproto.dev/method/phone.sendGroupCallEncryptedMessage/)
* Telegram docs : [core.telegram.org/method/phone.sendGroupCallEncryptedMessage](https://core.telegram.org/method/phone.sendGroupCallEncryptedMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `call` | [`InputGroupCall`](../../type/InputGroupCall/README.md) | Required | Conference call that should receive the encrypted message or reaction |
| `encrypted_message` | `bytes` | Required | Complete encrypted message or reaction packet produced as specified here |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `GROUPCALL_INVALID` | The specified group call is invalid |

## Related

[`phone.sendGroupCallMessage`](../../method/phone.sendGroupCallMessage/README.md) , [`phone.deleteGroupCallMessages`](../../method/phone.deleteGroupCallMessages/README.md) , [`phone.deleteGroupCallParticipantMessages`](../../method/phone.deleteGroupCallParticipantMessages/README.md) , [`phone.checkGroupCall`](../../method/phone.checkGroupCall/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md) , [`phone.discardGroupCall`](../../method/phone.discardGroupCall/README.md) , [`phone.getGroupCall`](../../method/phone.getGroupCall/README.md) , [`phone.joinGroupCall`](../../method/phone.joinGroupCall/README.md)

## Layer history

* [Layer 216](../../layer/216/README.md) : Added
