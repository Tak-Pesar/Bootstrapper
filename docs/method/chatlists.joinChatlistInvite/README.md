[Overview](../../README.md) / [Methods](../../methods.md) / [chatlists](../../methods.md#chatlists) / joinChatlistInvite

# chatlists.joinChatlistInvite

Import a chat folder deep link , joining some or all the chats in the folder

```tl
chatlists.joinChatlistInvite#a6b1e39a slug:string peers:Vector<InputPeer> = Updates;
```

* ID : `#a6b1e39a`
* Schema : API , Layer 233
* Added : [Layer 158](../../layer/158/README.md)
* LiveProto TL : [tl.liveproto.dev/method/chatlists.joinChatlistInvite/](https://tl.liveproto.dev/method/chatlists.joinChatlistInvite/)
* Telegram docs : [core.telegram.org/method/chatlists.joinChatlistInvite](https://core.telegram.org/method/chatlists.joinChatlistInvite)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `slug` | `string` | Required | slug obtained from a chat folder deep link |
| `peers` | `Vector<`[`InputPeer`](../../type/InputPeer/README.md)`>` | Required | List of new chats to join, fetched using [chatlists.checkChatlistInvite](../../method/chatlists.checkChatlistInvite/README.md) and filtered as specified in the documentation |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNELS_TOO_MUCH` | You have joined too many channels/supergroups |
| 400 | `CHATLISTS_TOO_MUCH` | You have created too many folder links, hitting the chatlist\_invites\_limit\_default/chatlist\_invites\_limit\_premium limits |
| 400 | `FILTER_INCLUDE_EMPTY` | The include\_peers vector of the filter is empty |
| 400 | `INVITE_SLUG_EMPTY` | The specified invite slug is empty |
| 400 | `INVITE_SLUG_EXPIRED` | The specified chat folder link has expired |

## Related

[`chatlists.checkChatlistInvite`](../../method/chatlists.checkChatlistInvite/README.md) , [`chatlists.exportChatlistInvite`](../../method/chatlists.exportChatlistInvite/README.md) , [`chatlists.joinChatlistUpdates`](../../method/chatlists.joinChatlistUpdates/README.md) , [`chatlists.leaveChatlist`](../../method/chatlists.leaveChatlist/README.md) , [`chatlists.deleteExportedInvite`](../../method/chatlists.deleteExportedInvite/README.md) , [`chatlists.editExportedInvite`](../../method/chatlists.editExportedInvite/README.md) , [`chatlists.getChatlistUpdates`](../../method/chatlists.getChatlistUpdates/README.md) , [`chatlists.getExportedInvites`](../../method/chatlists.getExportedInvites/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Added
