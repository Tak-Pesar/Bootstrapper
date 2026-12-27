[Overview](../../README.md) / [Methods](../../methods.md) / [chatlists](../../methods.md#chatlists) / exportChatlistInvite

# chatlists.exportChatlistInvite

Export a folder , creating a chat folder deep link

```tl
chatlists.exportChatlistInvite#8472478e chatlist:InputChatlist title:string peers:Vector<InputPeer> = chatlists.ExportedChatlistInvite;
```

* ID : `#8472478e`
* Schema : API , Layer 233
* Added : [Layer 158](../../layer/158/README.md)
* LiveProto TL : [tl.liveproto.dev/method/chatlists.exportChatlistInvite/](https://tl.liveproto.dev/method/chatlists.exportChatlistInvite/)
* Telegram docs : [core.telegram.org/method/chatlists.exportChatlistInvite](https://core.telegram.org/method/chatlists.exportChatlistInvite)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `chatlist` | [`InputChatlist`](../../type/InputChatlist/README.md) | Required | The folder to export |
| `title` | `string` | Required | An optional name for the link |
| `peers` | `Vector<`[`InputPeer`](../../type/InputPeer/README.md)`>` | Required | The list of channels, group and supergroups to share with the link. Basic groups will automatically be converted to supergroups when invoking the method |

## Result

[`chatlists.ExportedChatlistInvite`](../../type/chatlists.ExportedChatlistInvite/README.md)

Constructors that can be returned : [`chatlists.exportedChatlistInvite`](../../constructor/chatlists.exportedChatlistInvite/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHATLISTS_TOO_MUCH` | You have created too many folder links, hitting the chatlist\_invites\_limit\_default/chatlist\_invites\_limit\_premium limits |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `FILTER_ID_INVALID` | The specified filter ID is invalid |
| 400 | `FILTER_NOT_SUPPORTED` | The specified filter cannot be used in this context |
| 400 | `INVITES_TOO_MUCH` | The maximum number of per-folder invites specified by the chatlist\_invites\_limit\_default/chatlist\_invites\_limit\_premium client configuration parameters was reached |
| 400 | `PEERS_LIST_EMPTY` | The specified list of peers is empty |

## Related

[`chatlists.checkChatlistInvite`](../../method/chatlists.checkChatlistInvite/README.md) , [`chatlists.joinChatlistInvite`](../../method/chatlists.joinChatlistInvite/README.md) , [`chatlists.leaveChatlist`](../../method/chatlists.leaveChatlist/README.md) , [`chatlists.deleteExportedInvite`](../../method/chatlists.deleteExportedInvite/README.md) , [`chatlists.editExportedInvite`](../../method/chatlists.editExportedInvite/README.md) , [`chatlists.getChatlistUpdates`](../../method/chatlists.getChatlistUpdates/README.md) , [`chatlists.getExportedInvites`](../../method/chatlists.getExportedInvites/README.md) , [`chatlists.hideChatlistUpdates`](../../method/chatlists.hideChatlistUpdates/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Added
