[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / editChatAbout

# messages.editChatAbout

Edit the description of a group/supergroup/channel

```tl
messages.editChatAbout#def60797 peer:InputPeer about:string = Bool;
```

* ID : `#def60797`
* Schema : API , Layer 233
* Added : [Layer 93](../../layer/93/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.editChatAbout/](https://tl.liveproto.dev/method/messages.editChatAbout/)
* Telegram docs : [core.telegram.org/method/messages.editChatAbout](https://core.telegram.org/method/messages.editChatAbout)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The group/supergroup/channel |
| `about` | `string` | Required | The new description |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ABOUT_NOT_MODIFIED` | About text has not changed |
| 400 | `CHAT_ABOUT_TOO_LONG` | Chat about too long |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 403 | `CHAT_WRITE_FORBIDDEN` | You can't write in this chat |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.editChatAdmin`](../../method/messages.editChatAdmin/README.md) , [`messages.editChatCreator`](../../method/messages.editChatCreator/README.md) , [`messages.editChatPhoto`](../../method/messages.editChatPhoto/README.md) , [`messages.editChatTitle`](../../method/messages.editChatTitle/README.md) , [`messages.editChatParticipantRank`](../../method/messages.editChatParticipantRank/README.md) , [`messages.editExportedChatInvite`](../../method/messages.editExportedChatInvite/README.md) , [`messages.editChatDefaultBannedRights`](../../method/messages.editChatDefaultBannedRights/README.md) , [`messages.createChat`](../../method/messages.createChat/README.md)

## Layer history

* [Layer 93](../../layer/93/README.md) : Added
