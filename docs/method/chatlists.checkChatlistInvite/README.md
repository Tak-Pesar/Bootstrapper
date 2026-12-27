[Overview](../../README.md) / [Methods](../../methods.md) / [chatlists](../../methods.md#chatlists) / checkChatlistInvite

# chatlists.checkChatlistInvite

Obtain information about a chat folder deep link

```tl
chatlists.checkChatlistInvite#41c10fff slug:string = chatlists.ChatlistInvite;
```

* ID : `#41c10fff`
* Schema : API , Layer 233
* Added : [Layer 158](../../layer/158/README.md)
* LiveProto TL : [tl.liveproto.dev/method/chatlists.checkChatlistInvite/](https://tl.liveproto.dev/method/chatlists.checkChatlistInvite/)
* Telegram docs : [core.telegram.org/method/chatlists.checkChatlistInvite](https://core.telegram.org/method/chatlists.checkChatlistInvite)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `slug` | `string` | Required | slug obtained from the chat folder deep link |

## Result

[`chatlists.ChatlistInvite`](../../type/chatlists.ChatlistInvite/README.md)

Constructors that can be returned : [`chatlists.chatlistInviteAlready`](../../constructor/chatlists.chatlistInviteAlready/README.md) , [`chatlists.chatlistInvite`](../../constructor/chatlists.chatlistInvite/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `INVITE_SLUG_EMPTY` | The specified invite slug is empty |
| 400 | `INVITE_SLUG_EXPIRED` | The specified chat folder link has expired |

## Related

[`chatlists.exportChatlistInvite`](../../method/chatlists.exportChatlistInvite/README.md) , [`chatlists.joinChatlistInvite`](../../method/chatlists.joinChatlistInvite/README.md) , [`chatlists.leaveChatlist`](../../method/chatlists.leaveChatlist/README.md) , [`chatlists.deleteExportedInvite`](../../method/chatlists.deleteExportedInvite/README.md) , [`chatlists.editExportedInvite`](../../method/chatlists.editExportedInvite/README.md) , [`chatlists.getChatlistUpdates`](../../method/chatlists.getChatlistUpdates/README.md) , [`chatlists.getExportedInvites`](../../method/chatlists.getExportedInvites/README.md) , [`chatlists.hideChatlistUpdates`](../../method/chatlists.hideChatlistUpdates/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Added
