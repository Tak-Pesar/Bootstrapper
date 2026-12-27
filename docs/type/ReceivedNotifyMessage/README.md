[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ReceivedNotifyMessage

# ReceivedNotifyMessage

Confirmation of message receipt

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ReceivedNotifyMessage/](https://tl.liveproto.dev/type/ReceivedNotifyMessage/)
* Telegram docs : [core.telegram.org/type/ReceivedNotifyMessage](https://core.telegram.org/type/ReceivedNotifyMessage)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`receivedNotifyMessage`](../../constructor/receivedNotifyMessage/README.md) | `#a384b779` | Message ID, for which PUSH-notifications were cancelled |

## Signature

```tl
receivedNotifyMessage#a384b779 id:int flags:int = ReceivedNotifyMessage;
```

## Used by

### Returned by 1

[`messages.receivedMessages`](../../method/messages.receivedMessages/README.md)

## Layer history

* [Layer 28](../../layer/28/README.md) : Added
