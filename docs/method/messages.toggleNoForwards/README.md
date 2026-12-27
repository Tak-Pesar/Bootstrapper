[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / toggleNoForwards

# messages.toggleNoForwards

Enable or disable content protection on a channel, group or private chat

```tl
messages.toggleNoForwards#b2081a35 flags:# peer:InputPeer enabled:Bool request_msg_id:flags.0?int = Updates;
```

* ID : `#b2081a35`
* Schema : API , Layer 233
* Added : [Layer 135](../../layer/135/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.toggleNoForwards/](https://tl.liveproto.dev/method/messages.toggleNoForwards/)
* Telegram docs : [core.telegram.org/method/messages.toggleNoForwards](https://core.telegram.org/method/messages.toggleNoForwards)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The chat or channel |
| `enabled` | [`Bool`](../../type/Bool/README.md) | Required | Enable or disable content protection |
| `request_msg_id` | `int` | Optional `flags.0` | Used only inside private chats to accept or refuse a request to disable content protection, see here for more info on the full flow |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `REQUEST_MSG_EXPIRED` | The request specified in request\_msg\_id has already expired |

## Related

[`messages.forwardMessages`](../../method/messages.forwardMessages/README.md)

## Layer history

* [Layer 223](../../layer/223/README.md) : Changed
* [Layer 135](../../layer/135/README.md) : Added
