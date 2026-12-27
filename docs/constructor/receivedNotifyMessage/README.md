[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / receivedNotifyMessage

# receivedNotifyMessage

Message ID, for which PUSH-notifications were cancelled

```tl
receivedNotifyMessage#a384b779 id:int flags:int = ReceivedNotifyMessage;
```

* ID : `#a384b779`
* Schema : API , Layer 233
* Added : [Layer 28](../../layer/28/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/receivedNotifyMessage/](https://tl.liveproto.dev/constructor/receivedNotifyMessage/)
* Telegram docs : [core.telegram.org/constructor/receivedNotifyMessage](https://core.telegram.org/constructor/receivedNotifyMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `int` | Required | Message ID, for which PUSH-notifications were canceled |
| `flags` | `int` | Required | Reserved for future use |

## Type

[`ReceivedNotifyMessage`](../../type/ReceivedNotifyMessage/README.md)

## Related

[`message`](../../constructor/message/README.md) , [`draftMessage`](../../constructor/draftMessage/README.md) , [`encryptedMessage`](../../constructor/encryptedMessage/README.md) , [`ephemeralMessage`](../../constructor/ephemeralMessage/README.md) , [`messageEmpty`](../../constructor/messageEmpty/README.md) , [`messageRange`](../../constructor/messageRange/README.md) , [`messageReactions`](../../constructor/messageReactions/README.md) , [`messageReactor`](../../constructor/messageReactor/README.md)

## Layer history

* [Layer 28](../../layer/28/README.md) : Added
