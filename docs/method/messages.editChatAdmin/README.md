[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / editChatAdmin

# messages.editChatAdmin

Make a user admin in a basic group

```tl
messages.editChatAdmin#a85bd1c2 chat_id:long user_id:InputUser is_admin:Bool = Bool;
```

* ID : `#a85bd1c2`
* Schema : API , Layer 233
* Added : [Layer 40](../../layer/40/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.editChatAdmin/](https://tl.liveproto.dev/method/messages.editChatAdmin/)
* Telegram docs : [core.telegram.org/method/messages.editChatAdmin](https://core.telegram.org/method/messages.editChatAdmin)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `chat_id` | `long` | Required | The ID of the group |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | The user to make admin |
| `is_admin` | [`Bool`](../../type/Bool/README.md) | Required | Whether to make them admin |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `USER_ID_INVALID` | The provided user ID is invalid |
| 400 | `USER_NOT_PARTICIPANT` | You're not a member of this supergroup/channel |

## Related

[`messages.editChatAbout`](../../method/messages.editChatAbout/README.md) , [`messages.editChatCreator`](../../method/messages.editChatCreator/README.md) , [`messages.editChatPhoto`](../../method/messages.editChatPhoto/README.md) , [`messages.editChatTitle`](../../method/messages.editChatTitle/README.md) , [`messages.editChatParticipantRank`](../../method/messages.editChatParticipantRank/README.md) , [`messages.editExportedChatInvite`](../../method/messages.editExportedChatInvite/README.md) , [`messages.editChatDefaultBannedRights`](../../method/messages.editChatDefaultBannedRights/README.md) , [`messages.createChat`](../../method/messages.createChat/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Added
