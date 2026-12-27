[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / editChatTitle

# messages.editChatTitle

Changes chat name and sends a service message on it

```tl
messages.editChatTitle#73783ffd chat_id:long title:string = Updates;
```

* ID : `#73783ffd`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.editChatTitle/](https://tl.liveproto.dev/method/messages.editChatTitle/)
* Telegram docs : [core.telegram.org/method/messages.editChatTitle](https://core.telegram.org/method/messages.editChatTitle)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `chat_id` | `long` | Required | Chat ID |
| `title` | `string` | Required | New chat name, different from the old one |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 400 | `CHAT_TITLE_EMPTY` | No chat title provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.editChatAbout`](../../method/messages.editChatAbout/README.md) , [`messages.editChatAdmin`](../../method/messages.editChatAdmin/README.md) , [`messages.editChatCreator`](../../method/messages.editChatCreator/README.md) , [`messages.editChatPhoto`](../../method/messages.editChatPhoto/README.md) , [`messages.editChatParticipantRank`](../../method/messages.editChatParticipantRank/README.md) , [`messages.editExportedChatInvite`](../../method/messages.editExportedChatInvite/README.md) , [`messages.editChatDefaultBannedRights`](../../method/messages.editChatDefaultBannedRights/README.md) , [`messages.createChat`](../../method/messages.createChat/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 27](../../layer/27/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
