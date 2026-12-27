[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getOutboxReadDate

# messages.getOutboxReadDate

Get the exact read date of one of our messages, sent to a private chat with another user

```tl
messages.getOutboxReadDate#8c4bfe5d peer:InputPeer msg_id:int = OutboxReadDate;
```

* ID : `#8c4bfe5d`
* Schema : API , Layer 233
* Added : [Layer 172](../../layer/172/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getOutboxReadDate/](https://tl.liveproto.dev/method/messages.getOutboxReadDate/)
* Telegram docs : [core.telegram.org/method/messages.getOutboxReadDate](https://core.telegram.org/method/messages.getOutboxReadDate)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The user to whom we sent the message |
| `msg_id` | `int` | Required | The message ID |

## Result

[`OutboxReadDate`](../../type/OutboxReadDate/README.md)

Constructors that can be returned : [`outboxReadDate`](../../constructor/outboxReadDate/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `MESSAGE_NOT_READ_YET` | The specified message wasn't read yet |
| 400 | `MESSAGE_TOO_OLD` | The message is too old, the requested information is not available |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 403 | `USER_PRIVACY_RESTRICTED` | The user's privacy settings do not allow you to do this |
| 403 | `YOUR_PRIVACY_RESTRICTED` | You cannot fetch the read date of this message because you have disallowed other users to do so for your messages; to fix, allow other users to see your exact last online date OR purchase a Telegram Premium subscription |

## Layer history

* [Layer 172](../../layer/172/README.md) : Added
