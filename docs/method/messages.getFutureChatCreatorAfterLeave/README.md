[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / getFutureChatCreatorAfterLeave

# messages.getFutureChatCreatorAfterLeave

Group/channel owners only: returns the ID of the user that will become the new owner of the group if we decide to leave the group, see here for more info on the full flow

```tl
messages.getFutureChatCreatorAfterLeave#3b7d0ea6 peer:InputPeer = User;
```

* ID : `#3b7d0ea6`
* Schema : API , Layer 233
* Added : [Layer 223](../../layer/223/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.getFutureChatCreatorAfterLeave/](https://tl.liveproto.dev/method/messages.getFutureChatCreatorAfterLeave/)
* Telegram docs : [core.telegram.org/method/messages.getFutureChatCreatorAfterLeave](https://core.telegram.org/method/messages.getFutureChatCreatorAfterLeave)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The basic group/supergroup/channel we're about to leave |

## Result

[`User`](../../type/User/README.md)

Constructors that can be returned : [`userEmpty`](../../constructor/userEmpty/README.md) , [`user`](../../constructor/user/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_ID_INVALID` | The specified supergroup ID is invalid |

## Related

[`messages.editChatCreator`](../../method/messages.editChatCreator/README.md) , [`messages.getChats`](../../method/messages.getChats/README.md) , [`messages.getCommonChats`](../../method/messages.getCommonChats/README.md) , [`messages.getFullChat`](../../method/messages.getFullChat/README.md) , [`messages.getChatInviteImporters`](../../method/messages.getChatInviteImporters/README.md) , [`messages.getExportedChatInvite`](../../method/messages.getExportedChatInvite/README.md) , [`messages.getExportedChatInvites`](../../method/messages.getExportedChatInvites/README.md) , [`messages.createChat`](../../method/messages.createChat/README.md)

## Layer history

* [Layer 223](../../layer/223/README.md) : Added
