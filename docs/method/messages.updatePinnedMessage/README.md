[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / updatePinnedMessage

# messages.updatePinnedMessage

Pin a message

```tl
messages.updatePinnedMessage#d2aaf7ec flags:# silent:flags.0?true unpin:flags.1?true pm_oneside:flags.2?true peer:InputPeer id:int = Updates;
```

* ID : `#d2aaf7ec`
* Schema : API , Layer 233
* Added : [Layer 87](../../layer/87/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.updatePinnedMessage/](https://tl.liveproto.dev/method/messages.updatePinnedMessage/)
* Telegram docs : [core.telegram.org/method/messages.updatePinnedMessage](https://core.telegram.org/method/messages.updatePinnedMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `silent` | `true` | Flag `flags.0` | Pin the message silently, without triggering a notification |
| `unpin` | `true` | Flag `flags.1` | Whether the message should unpinned or pinned |
| `pm_oneside` | `true` | Flag `flags.2` | Whether the message should only be pinned on the local side of a one-to-one chat |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The peer where to pin the message |
| `id` | `int` | Required | The message to pin or unpin |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_ONESIDE_NOT_AVAIL` | Bots can't pin messages in PM just for themselves |
| 400 | `BUSINESS_CONNECTION_INVALID` | The connection\_id passed to the wrapping [invokeWithBusinessConnection](../../method/invokeWithBusinessConnection/README.md) call is invalid |
| 400 | `BUSINESS_PEER_INVALID` | Messages can't be set to the specified peer through the current business connection |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_INVALID` | Invalid chat |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `INPUT_USER_DEACTIVATED` | The specified user was deleted |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `PIN_RESTRICTED` | You can't pin messages |
| 400 | `USER_BANNED_IN_CHANNEL` | You're banned from sending messages in supergroups/channels |

## Related

[`messages.updatePinnedForumTopic`](../../method/messages.updatePinnedForumTopic/README.md) , [`messages.deleteMessages`](../../method/messages.deleteMessages/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.receivedMessages`](../../method/messages.receivedMessages/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md) , [`messages.clickSponsoredMessage`](../../method/messages.clickSponsoredMessage/README.md)

## Layer history

* [Layer 120](../../layer/120/README.md) : Changed
* [Layer 87](../../layer/87/README.md) : Added
