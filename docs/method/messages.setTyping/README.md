[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / setTyping

# messages.setTyping

Sends a current user typing event (see [SendMessageAction](../../type/SendMessageAction/README.md) for all event types) to a conversation partner or group

```tl
messages.setTyping#58943ee2 flags:# peer:InputPeer top_msg_id:flags.0?int action:SendMessageAction = Bool;
```

* ID : `#58943ee2`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.setTyping/](https://tl.liveproto.dev/method/messages.setTyping/)
* Telegram docs : [core.telegram.org/method/messages.setTyping](https://core.telegram.org/method/messages.setTyping)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Target user or group |
| `top_msg_id` | `int` | Optional `flags.0` | Topic ID |
| `action` | [`SendMessageAction`](../../type/SendMessageAction/README.md) | Required | Type of action |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BUSINESS_CONNECTION_INVALID` | The connection\_id passed to the wrapping [invokeWithBusinessConnection](../../method/invokeWithBusinessConnection/README.md) call is invalid |
| 400 | `BUSINESS_PEER_INVALID` | Messages can't be set to the specified peer through the current business connection |
| 400 | `BUSINESS_PEER_USAGE_MISSING` | You cannot send a message to a user through a business connection if the user hasn't recently contacted us |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_MONOFORUM_UNSUPPORTED` | Monoforums do not support this feature |
| 406 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 403 | `GROUPCALL_FORBIDDEN` | The specified group call cannot be used in this context |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `MESSAGE_TOO_LONG` | The provided message is too long |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 406 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `TEXTDRAFT_PEER_INVALID` | [sendMessageTextDraftAction](../../constructor/sendMessageTextDraftAction/README.md) can only be used in private 1-on-1 chats |
| 400 | `USER_BANNED_IN_CHANNEL` | You're banned from sending messages in supergroups/channels |
| 403 | `USER_IS_BLOCKED` | You were blocked by this user |
| 400 | `USER_IS_BOT` | Bots can't send messages to other bots |

## Related

[`messages.setEncryptedTyping`](../../method/messages.setEncryptedTyping/README.md)

## Layer history

* [Layer 119](../../layer/119/README.md) : Changed
* [Layer 18](../../layer/18/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
