[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / unpinAllMessages

# messages.unpinAllMessages

Unpin all pinned messages

```tl
messages.unpinAllMessages#62dd747 flags:# peer:InputPeer top_msg_id:flags.0?int saved_peer_id:flags.1?InputPeer = messages.AffectedHistory;
```

* ID : `#062dd747`
* Schema : API , Layer 233
* Added : [Layer 120](../../layer/120/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.unpinAllMessages/](https://tl.liveproto.dev/method/messages.unpinAllMessages/)
* Telegram docs : [core.telegram.org/method/messages.unpinAllMessages](https://core.telegram.org/method/messages.unpinAllMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Chat where to unpin |
| `top_msg_id` | `int` | Optional `flags.0` | Forum topic where to unpin |
| `saved_peer_id` | [`InputPeer`](../../type/InputPeer/README.md) | Optional `flags.1` | If set, must be equal to the ID of a monoforum topic, and will unpin all messages pinned in the passed monoforum topic |

## Result

[`messages.AffectedHistory`](../../type/messages.AffectedHistory/README.md)

Constructors that can be returned : [`messages.affectedHistory`](../../constructor/messages.affectedHistory/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.deleteMessages`](../../method/messages.deleteMessages/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.receivedMessages`](../../method/messages.receivedMessages/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md) , [`messages.clickSponsoredMessage`](../../method/messages.clickSponsoredMessage/README.md) , [`messages.deleteScheduledMessages`](../../method/messages.deleteScheduledMessages/README.md)

## Layer history

* [Layer 204](../../layer/204/README.md) : Changed
* [Layer 148](../../layer/148/README.md) : Changed
* [Layer 120](../../layer/120/README.md) : Added
